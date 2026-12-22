FROM nginx:1.31.5

RUN apt-get update && apt-get install -y nodejs npm

COPY nginx.conf /etc/nginx/nginx.conf

WORKDIR /build
COPY . .
RUN npm ci
RUN npm run build
RUN cp -r dist/. /srv
