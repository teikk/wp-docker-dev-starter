# Simple Starter for developing WordPress stuff
For local development uses only

## TODOs
* Implement installing plugins through composer [x]
* Possibly add Plugin Activation Manifest for different environments
* Implement support Roots Bedrock

## Spawning speparate CRON worker
```yml 
  cron:
    build:
      context: .
      target: php_dev
      dockerfile: ./Dockerfile
      args:
        - UID=${UID:-1337}
        - GID=${GID:-1337}
    init: true
    restart: unless-stopped
    working_dir: /opt/app
    user: root
    command:
      - sh
      - -c
      - |
        cp /docker-cron/crontab /etc/crontabs/developer
        chown root:root /etc/crontabs/developer
        chmod 600 /etc/crontabs/developer
        exec crond -f -l 8 -L /dev/stdout
    volumes:
      - ./:/opt/app/
      - ./docker/crontab:/docker-cron/crontab:ro
```