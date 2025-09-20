bin/start:
	@docker-compose up -d

bin/stop:
	@docker-compose stop

bin/restart: bin/stop bin/start

bin/bash:
	@docker-compose exec fpm /bin/bash

bin/root:
	@docker-compose exec -u root fpm /bin/bash