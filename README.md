# Steps to up Docker containers for the NinaCare App on Windows

### 1. Need to install docker to the Ubuntu WSL (skip it if you already have)
> sudo apt install curl
>
> curl -fsSL https://get.docker.com -o get-docker.sh
>
> chmod +x get-docker.sh
>
> sudo ./get-docker.sh

### 2. Clone the project
> git clone git@github.com:Jeyhun023/nina-care-app.git
>
> cd nina-care-app
>
> cp .env.example .env

### 3. Start the project

Run init
> make init
>
> make artisan migrate
>
> make artisan db:seed

Go to `http://localhost:8000/` address in browser

All available `make` commands can be seen by running the following:
> make help
