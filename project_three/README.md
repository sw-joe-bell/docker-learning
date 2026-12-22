This project involves using a multi-stage build to keep build tools out of a final image. It builds on the app from project two, which now has a separate front end.

The front end is written in JavaScript and must be built using Node before it can be used. The `web` service serves the built files using nginx, and passes any request starting with `/api` to the Laravel app.

The stack already works. However, the `web` image contains Node and all of the packages used to build the front end, even though only the built files are needed to run it.

### Prerequisite Reading
- [ ] [Multi-stage builds](https://docs.docker.com/build/building/multi-stage/)
- [ ] [COPY --from](https://docs.docker.com/reference/dockerfile/#copy---from)
- [ ] [Node image](https://hub.docker.com/_/node)

### Tasks
- [ ] Modify `web/Dockerfile` so that the final image contains the built front end, but not Node or the `node_modules` directory. The app must still work at `http://localhost:8080`. You must not run `npm` on your host or modify any other files.

### Tips
- Run the stack and make a note of the size of the `web` image before you change anything. `docker image ls` shows the size of each image.
- Use `docker compose up --build` to rebuild the images after changing a `Dockerfile`.
- `npm ci` installs the packages, and `npm run build` writes the built front end to a directory named `dist`.
- `docker compose exec web node --version` can be used to check whether the running container contains Node. It should fail once the task is complete.
- MariaDB can take a few seconds to start. If the page shows an error straight after starting the stack, wait a moment and refresh.
