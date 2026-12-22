This project involves using Docker Compose to run a small Laravel app alongside a MariaDB database. The app has a single page that lists the rows of a `books` table and has a form for adding more.

### Prerequisite Reading
- [ ] [How Compose works](https://docs.docker.com/compose/intro/compose-application-model/)
- [ ] [Networking in Compose](https://docs.docker.com/compose/how-tos/networking)
- [ ] [Volumes](https://docs.docker.com/engine/storage/volumes/)
- [ ] [Bind Mounts](https://docs.docker.com/engine/storage/bind-mounts)
- [ ] [Compose services reference](https://docs.docker.com/reference/compose-file/services/)
- [ ] [MariaDB image](https://hub.docker.com/_/mariadb)

### Tasks
- [ ] Modify `compose.yaml` to add a MariaDB service, so that the rows from the database are shown at `http://localhost:8080`. You must not modify `init.sql` or anything inside the `app` directory.
- [ ] Add a book using the form on the page. The book must still be shown after running `docker compose down` followed by `docker compose up`. You must not modify `init.sql` to do this.

### Tips
- `app/config/database.php` shows how the app connects to the database.
- `init.sql` does not create a database, it expects one to exist already.
- MariaDB can take a few seconds to start. If the page shows a connection error straight after starting the stack, wait a moment and refresh.
- `docker compose logs {service_name}` shows the output of a service, and `docker compose exec {service_name} bash` opens a shell session inside of it.
- `init.sql` keeps this project simple. Real Laravel projects manage their tables using [migrations](https://laravel.com/docs/migrations).
