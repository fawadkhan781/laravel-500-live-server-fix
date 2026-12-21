# Laravel 500 Error Only on the Live Server: Permission Fix

**Live Site Fixes #1** · Real website problems fixed in about 30 seconds.
Watch the short: [youtube.com/shorts/fQOWGFf3kJ4](https://youtube.com/shorts/fQOWGFf3kJ4)

Your Laravel app works on your computer, but the live server shows **500 Server Error**.
A very common cause: the web server can't write to `storage/` and `bootstrap/cache/`.

## The error in the log
```
The stream or file ".../storage/logs/laravel.log" could not be opened in append mode:
Failed to open stream: Permission denied
```

## Before and after
| Before: HTTP 500 | After: HTTP 200 |
|---|---|
| ![HTTP 500](docs/before-500.png) | ![HTTP 200](docs/after-200.png) |

## The 3-step check
1. **Keep `APP_DEBUG=false` on the live site.** A debug page can show your keys to any visitor.
2. **Read the error log first:** `storage/logs/laravel.log` and your web server's error log.
3. **Give the folders to the web server user and set 775:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```
On some hosts the user is `nginx`, `apache` or your cPanel user instead of `www-data`.

## Try it yourself
This repo is a **minimal demo** with Laravel's folder layout (plain PHP, not a full Laravel install), so you can reproduce the error in a minute on a Linux server with Apache or Nginx + PHP-FPM running as `www-data`:
1. Point the site's document root at `public/`.
2. Run `./break.sh`: `storage/` becomes unwritable for `www-data` and the page returns **500**.
3. Run `./fix.sh`: the folders go back to `www-data` and the page returns **200**.

## Author
**Fawad Khan**, Full-Stack Web & AI Engineer
Portfolio and case studies: [fawadkhan.dev](https://www.fawadkhan.dev) · YouTube: [@fawadkhandev](https://www.youtube.com/@fawadkhandev)
