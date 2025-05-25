# General information:

For this assignment, you will need to implement a set of Docker containers interacting among themselves. Technical details and information on the evaluation of the work are provided in the following.

# The need:

You have a vulnerable web service and you need to make it secure. Nevertheless, as it is not possible to modify the web server component itself, you need to implement a dedicated "proxy" filtering out malicious messages. So, each client interacts with the vulnerable services through the proxy component. 

# In detail, it will me mandatory to implement the following Docker components:

1. A web server vulnerable to at least one attack (e.g., SQL injection, XSS, DoS, exploit, etc.).
2. A HTTP proxy server (also referred as "bridge" in the following) used to access the web server and implementing a filter able to mitigate the exploitable vulnerabilities. Such filter has to be enabled or disabled programmatically.
3. A node implementing the attacker, able to exploit the affected vulnerabilities and to show if the exploitation is successful or not.

It will also be mandatory to prepare a proper README.md file detailing how to run your scenario, with build and run information in order to make it simple to replicate your scenario.

# Release instructions:

The tool source code must be released as a single ZIP file on the AulaWeb page of the course, also including a README.md mark-down text file with detailed step-by-step instructions useful to replicate the scenario from scratch, with information on how to run, test and set up the considered services, used for the oral live demonstration.

All submissions have to be sent within the assignment deadline. Late submissions (only a few extra hours will be provided) will get the mark decreased of 2 points per day or fraction.

# Evaluation:

Evaluation of the assignment will consider the following:

- Sufficient (passed/not passed): the mandatory components are implemented, working and respond to the assignment.
- Vulnerabilities support (3 points max): one point for each additional vulnerability type implemented (e.g., as 1 vulnerability is mandatory, 2 vulnerabilities of diffrent type get 1 point, 3 vulnerabilities of different type get 2 points, etc.).
- Code quality (2 points max): proper comments, structure, the ability to manage specific conditions will be evaluated, along with the designing and programming approaches adopted.
- README.md file quality (3 point max): the README.md file provided is explainatory and written according to the requirements.
- Dynamic configuration (1 points max): the support to each considered vulnerability is enabled/disabled through dedicated Docker environment variables.
- Extensibility (4 points max): the bridge component is implemented in an extensible way; users can take the base component and implement a custom module, dynamically loaded at run-time, to address one specific vulnerability; also, support to the considered vulnerabilities is implemented in such a way.

Evaluation will take around two weeks, even more in the August-September period, although typical times are just a few days. In case of urgency, please send an email specifying the reasons and the deadline to prof. Cambiaso.

# Oral examination:

The submitted work will be discussed during the oral part of the exam. In detail, the evaluation will also involve an (informal) oral discussion of the implemented system, with live execution of it. Therefore, it will be needed to replicate and run the implemented tools during a live demonstration (typically, done via telco). 

# FAQ:

- Is it mandatory to implement a set of containers? Can't I just implement a set of services? No, while you could use tools different from Docker (like Kubernetes or Podman), it is mandatory to implement the services as containers.
- Is it needed to implement HTTPS? No, it's not.
- Is it needed to implement some kind of authentication? No, it's not.
- Can I use already existent intentionally vulnerable web containers? Yes, but you will need to implement protection from a set of vulnerabilities, detailing which ones in the README.md file.
- What should the proxy/bridge do when a vulnerability exploitation is detected/found? You're free to choose: for instance, you could close the connection or provide a HTTP error. Of course, the exploitation has to be unsuccessful.
- What do you suggest to implement extensibility? You can take a look at the approach used in DockerChannel (and related paper mentioned at the provided link).
- Can I implement extensibility in a different way? Yes, you're free to impelment it, but please consider it will be relevant to support the developer implementing a custom component/module/class as much as possible.
- Why is it needed to implement a "proxy" component; can't I directly fix the vulnerable container? No, this is the main concept behind the assignment: as mentioned during the lessons, in some cases, it is not possible to modify software in production and you still need to protect it: the use of a bridge is one of the possible solutions.
- Can I use a different programming language? Yes, you're free to use the programming language you prefer.
- Can I make my work public? Yes, you can do that, but after you got the final evaluation mark. In that case, if you wish, you can mention me with my GitHub profile @auino.
- Can I implement the vulnerable component as a set of components, including, e.g., a DBMS? Yes, you're free to implement it as you prefer, but please consider that the vulnerable entry-point is the HTTP/HTTPS web application. Similar considerations are valid for the other (bridge and attacker) components of the system.
If you need further information or are stuck in a specific context, use the dedicated forum on AulaWeb.

Some useful links (not mandatory to consider):

https://github.com/cybersecurity-cnr/DockerChannel
https://www.sciencedirect.com/science/article/pii/S2352711023002728