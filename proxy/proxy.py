from http.server import BaseHTTPRequestHandler, HTTPServer
from urllib.parse import urlparse
import http.client
import os
import re
import urllib.parse
import json

TARGET_HOST = os.environ.get("WEB_HOST", "vuln_web")
TARGET_PORT = int(os.environ.get("WEB_PORT", "80"))

# Mutable filter flags
FILTERS = {
    "sql": os.environ.get("FILTER_SQLI", "false").lower() == "true",
    "xss": os.environ.get("FILTER_XSS", "false").lower() == "true",
    "path": os.environ.get("FILTER_PATH", "false").lower() == "true"
}

def is_sql_injection(data):
    decoded = urllib.parse.unquote_plus(data)
    patterns = [
        r"(?i)(\bor\b|\band\b)\s+['\"]?\d+['\"]?\s*=\s*['\"]?\d+",
        r"(?i)['\"]\s*or\s*['\"]?.+?['\"]?\s*=\s*['\"]?.+?['\"]",
        r"(?i)(union(\s+all)?\s+select)",
        r"(?i)['\"]\s*--",
        r"(?i)['\"]\s*#",
        r"(?i)1\s*=\s*1",
        r"(?i)\bSELECT\b.+\bFROM\b",
        r"(?i)\bselect\b\s*@@\w+",                    # Matches SELECT @@version etc.
        r"(?i)\bconvert\s*\(",                        # Matches CONVERT(
        r"(?i)\bcast\s*\(",                           # Matches CAST(
        r"(?i)\bsleep\s*\(",                          # Time-based attacks
        r"(?i)\bbenchmark\s*\(",
        r"(?i)\bwaitfor\b\s+delay\b",
        r"(?i)\bselect\b\s+@@\w+",                    # SELECT @@version
        r"(?i)\bextractvalue\s*\(",                   # extractvalue(
        r"(?i)\bupdatexml\s*\(",                      # updatexml(
        r"(?i)\bconcat\s*\(",                         # concat(
        r"(?i)\buser\s*\(\)",                         # user()
        r"(?i)\bascii\s*\(",                          # ascii(
        r"(?i)\bsubstring\s*\(",                      # substring(
        r"(?i)\bsleep\s*\(",                          # MySQL sleep
        r"(?i)\bpg_sleep\s*\(",                       # PostgreSQL sleep
        r"(?i)\bbenchmark\s*\(",                      # MySQL benchmark()
        r"(?i)\bwaitfor\b\s+delay",                   # MSSQL waitfor delay
        r"(?i)\bselect\b\s+\(",                       # nested SELECT(
        r"(?i)\b@@version\b",                         # direct version fingerprinting
    ]

    return any(re.search(p, decoded) for p in patterns)

def is_xss(data):
    decoded = urllib.parse.unquote_plus(data).lower()
    patterns = [
        r"<script.*?>.*?</script>",
        r"on\w+\s*=",
        r"javascript:",
        r"<.*?src\s*=\s*['\"]?javascript:",
        r"<iframe.*?>",
        r"<object.*?>",
        r"<embed.*?>",
        r"document\.cookie",
        r"eval\(",
        r"alert\(",
        r"<svg.*?on\w+\s*=.*?>",
        r"<img.*?on\w+\s*=.*?>"
    ]
    return any(re.search(p, decoded) for p in patterns)

def is_path_traversal(data):
    decoded = data
    for _ in range(3):  # decode multiple times
        decoded = urllib.parse.unquote_plus(decoded)

    decoded = decoded.replace('\\', '/').lower()

    traversal_patterns = [
        r"\.\./",          # ../
        r"\.\.\\",         # ..\
        r"\.\.%00",        # null byte
        r"\.\.%2f",        # ..%2f
        r"\.\.%5c",        # ..\ (encoded)
        r"\.\.\.+/",       # ....//
        r"%c0%ae",         # overlong UTF-8 encoding
    ]

    return any(re.search(p, decoded) for p in traversal_patterns)


class ProxyHandler(BaseHTTPRequestHandler):

    # handle HTTP GET requests
    def do_GET(self):
        # if the request is for the config endpoint, return the current filter settings
        if self.path == "/config":
            self.send_response(200)
            self.send_header("Content-Type", "application/json")
            self.end_headers()
            self.wfile.write(json.dumps(FILTERS).encode())
            return

        # if path filtering is enabled, check for path traversal
        if FILTERS["path"] and is_path_traversal(self.path):
            client_ip = self.client_address[0]
            user_agent = self.headers.get("User-Agent", "Unknown")
            host = self.headers.get("Host", "Unknown")
            print("[🚫 BLOCKED] Path Traversal detected!")
            print(f"    Client IP : {client_ip}")
            print(f"    Host      : {host}")
            print(f"    User-Agent: {user_agent}")
            print(f"    Path      : {self.path}")
            self.send_response(403)
            self.end_headers()
            # self.wfile.write(b"Blocked by proxy (Path Traversal)")
            self.wfile.write(b"Internal server error")
            return

        self.forward_request("GET")

    # handle HTTP POST requests
    def do_POST(self):
        # if the request is for the config endpoint, update the filter settings
        if self.path == "/config":
            content_length = int(self.headers.get("Content-Length", 0))
            body = self.rfile.read(content_length).decode()
            try:
                updates = json.loads(body)
                FILTERS["sql"] = bool(updates.get("sql", FILTERS["sql"]))
                FILTERS["xss"] = bool(updates.get("xss", FILTERS["xss"]))
                FILTERS["path"] = bool(updates.get("path", FILTERS["path"]))
                print(f"[~] Updated filters: {FILTERS}")
                self.send_response(200)
                self.end_headers()
                self.wfile.write(b"Filters updated.")
            except Exception as e:
                self.send_response(400)
                self.end_headers()
                self.wfile.write(f"Error: {str(e)}".encode())
            return

        content_length = int(self.headers.get("Content-Length", 0))
        post_data = self.rfile.read(content_length).decode()

        # if SQL injection filtering is enabled, check for SQLi patterns
        if FILTERS["sql"] and is_sql_injection(post_data):
            client_ip = self.client_address[0]
            user_agent = self.headers.get("User-Agent", "Unknown")
            host = self.headers.get("Host", "Unknown")
            print("[🚫 BLOCKED] SQL Injection detected!")
            print(f"    Client IP : {client_ip}")
            print(f"    Host      : {host}")
            print(f"    User-Agent: {user_agent}")
            print(f"    Path      : {self.path}")
            print(f"    Path: {self.path}")
            print(f"    Payload: {post_data}")
            self.send_response(403)
            self.end_headers()
            # self.wfile.write(b"Blocked by proxy (SQLi)")
            self.wfile.write(b"Internal server error")
            return

        # if XSS filtering is enabled, check for XSS patterns
        if FILTERS["xss"] and is_xss(post_data):
            client_ip = self.client_address[0]
            user_agent = self.headers.get("User-Agent", "Unknown")
            host = self.headers.get("Host", "Unknown")
            print("[🚫 BLOCKED] XSS attempt detected!")
            print(f"    Client IP : {client_ip}")
            print(f"    Host      : {host}")
            print(f"    User-Agent: {user_agent}")
            print(f"    Path      : {self.path}")
            print(f"    Path: {self.path}")
            print(f"    Payload: {post_data}")
            self.send_response(403)
            self.end_headers()
            # self.wfile.write(b"Blocked by proxy (XSS)")
            self.wfile.write(b"Internal server error")
            return

        # if path traversal filtering is enabled, check for path traversal patterns
        if FILTERS["path"] and is_path_traversal(post_data):
            client_ip = self.client_address[0]
            user_agent = self.headers.get("User-Agent", "Unknown")
            host = self.headers.get("Host", "Unknown")
            print("[🚫 BLOCKED] Path Traversal detected!")
            print(f"    Client IP : {client_ip}")
            print(f"    Host      : {host}")
            print(f"    User-Agent: {user_agent}")
            print(f"    Path      : {self.path}")
            print(f"    Path: {self.path}")
            print(f"    Payload: {post_data}")
            self.send_response(403)
            self.end_headers()
            # self.wfile.write(b"Blocked by proxy (Path Traversal)")
            self.wfile.write(b"Internal server error")
            return

        print(f"[>] POST to {self.path} with payload: {post_data}")
        self.forward_request("POST", post_data)

    
    def forward_request(self, method, body=None):
        conn = http.client.HTTPConnection(TARGET_HOST, TARGET_PORT)
        headers = {key: self.headers[key] for key in self.headers if key.lower() != "host"}

        if method == "GET":
            conn.request("GET", self.path, headers=headers)
        elif method == "POST":
            conn.request("POST", self.path, body=body, headers=headers)

        response = conn.getresponse()
        self.send_response(response.status)
        for key, value in response.getheaders():
            self.send_header(key, value)
        self.end_headers()
        self.wfile.write(response.read())

if __name__ == "__main__":
    print("[*] Proxy running on port 80...")
    print(f"    Initial filters: {FILTERS}")
    server = HTTPServer(("", 80), ProxyHandler)
    server.serve_forever()
