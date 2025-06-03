# Build all services
build:
	docker compose build

# Starts vuln_web + proxy 
up:
	docker compose up --build vuln_web proxy

# Starts interactive attack
interactive-attack:
	docker compose run --rm --service-ports attacker

# Starts automatic attack 
attack:
	docker compose run --rm --service-ports attacker python3 attacker.py --auto


# Stop everything, remove volumes and clean notes
down:
	rm -f vuln_web/pages/notes/*.txt || true
	docker compose down -v


# Restart everything cleanly
restart:
	make down
	make up

# View current filter config from proxy
check-config:
	curl http://localhost:8888/config || echo "Proxy not running?"

# Disable filters at runtime
disable-filters:
	curl -X POST http://localhost:8888/config \
		-H "Content-Type: application/json" \
		-d '{"sql": false, "xss": false, "path": false}'

# Enable filters at runtime
enable-filters:
	curl -X POST http://localhost:8888/config \
		-H "Content-Type: application/json" \
		-d '{"sql": true, "xss": true, "path": true}'


