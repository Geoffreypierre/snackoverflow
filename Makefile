DOCKER = docker compose
DOCKER_EXEC = docker compose exec
BACKEND = backend
FRONTEND = frontend
DATABASE = database
BASH = /bin/bash
SH = sh
CONSOLE = php bin/console

start:
	$(DOCKER) up -d

down:
	$(DOCKER) down

engine:
	$(DOCKER_EXEC) -it $(BACKEND) $(BASH)

frontapp:
	$(DOCKER_EXEC) -it $(FRONTEND) $(SH)

migration:
	$(DOCKER_EXEC) -it $(BACKEND) $(CONSOLE) make:migration

migrate:
	$(DOCKER_EXEC) -it $(BACKEND) $(CONSOLE) doctrine:migrations:migrate

cc:
	$(DOCKER_EXEC) -it $(BACKEND) $(CONSOLE) cache:clear