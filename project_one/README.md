This project involves using a container to run an instance of nginx that serves static HTML content.

### Prerequisite Reading
- [ ] [What is a container?](https://docs.docker.com/learn/content/what-is-a-container/)
- [ ] [Dockerfile overview](https://docs.docker.com/build/concepts/dockerfile/)
- [ ] [Running containers](https://docs.docker.com/engine/containers/run/)
- [ ] [Publishing ports](https://docs.docker.com/engine/network/port-publishing/#publishing-ports)
- [ ] [Bind mounts](https://docs.docker.com/engine/storage/bind-mounts/)

### Tasks
- [ ] Run an instance of the container so that `page_one.html` can be accessed using the following URL: `http://localhost:8080/page_one.html`
- [ ] Run an instance of the container that serves both `page_one.html` and `page_two.html`. You must not modify the contents of the `Dockerfile` to do this.

### Tips
- Use `--tag` when building an image to give the image a meaningful name.
- Use `--name` when running a container to give the container a meaningful name.
- Use `--rm` when running a container so that it is removed from your host once it has stopped. This can be used to prevent old containers from accumulating on your host.
- `docker exec -it {container_name} bash` can be used to open a shell session inside of a container. This is useful for inspecting the internal contents of a running container.
- Additional information about serving static content using nginx can be found [here](https://docs.nginx.com/nginx/admin-guide/web-server/serving-static-content/)
