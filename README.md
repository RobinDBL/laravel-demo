# Larvel demo

This is a demo project with laravel and livewire.
It sets up a database, and shows some data.

## create and run database

`composer setup`
`php artisan migrate:fresh --seed`

## Event page

The event page is visible behind a login and is availble at `/events`

## Login

username: `test@example.com`
password: `Password`

> It speaks for itself that this should not be ran in production


## Changed files from default project:

`resources/views/pages/event`
`routes/web.php`
`database/migrations`
`database/factories`
`database/seeders`
`app/Models`
