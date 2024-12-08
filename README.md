
## About

A company business website project, has an admin panel connected to the database to control all the content, comments, messages, users and settings.

## Technologies used on this website:

- PHP
- Laravel
- Breeze
- JavaScript
- jQuery
- CSS
- Bootstrap 5
- HTML

## Installation

First clone this repository, install the dependencies, and setup your .env file.

```
git clone https://julfikar@bitbucket.org/julfikar/bytecode.git
composer update
cp .env.example .env
```

Then create the necessary database.

```
php artisan db
create database bytecode_db
```

And run the initial migrations and seeders.

```
php artisan migrate --seed
```
Then need to run this command.
```
php artisan key:generate
php artisan serve
```

