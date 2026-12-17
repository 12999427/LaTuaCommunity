### Building and running your application

When you're ready, start your application by running:
`docker compose up --build`.

Your application will be available at http://localhost:8081.

### Aggiornare un database esistente al Modulo 9

Con un volume MySQL nuovo, Docker esegue automaticamente `sql/voti.sql` dopo `sql/init.sql`.
Se il volume contiene già utenti e componenti, avvia MySQL e applica la migrazione dalla cartella del progetto.

```sh
docker compose up -d --wait db
docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" exec mysql -u "$MYSQL_USER" "$MYSQL_DATABASE"' < sql/voti.sql
```

Il comando si può ripetere e conserva gli utenti, i componenti e i voti già presenti.

### PHP extensions
If your application requires specific PHP extensions to run, they will need to be added to the Dockerfile. Follow the instructions and example in the Dockerfile to add them.

### Deploying your application to the cloud

First, build your image, e.g.: `docker build -t myapp .`.
If your cloud uses a different CPU architecture than your development
machine (e.g., you are on a Mac M1 and your cloud provider is amd64),
you'll want to build the image for that platform, e.g.:
`docker build --platform=linux/amd64 -t myapp .`.

Then, push it to your registry, e.g. `docker push myregistry.com/myapp`.

Consult Docker's [getting started](https://docs.docker.com/go/get-started-sharing/)
docs for more detail on building and pushing.
