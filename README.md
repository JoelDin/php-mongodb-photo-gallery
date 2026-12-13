# PHP + MongoDB Photo Gallery

A photo-sharing web application built with **plain PHP (no framework)** following the
**MVC pattern**, with **MongoDB** as the database. Users can sign up, upload photos
(public or private), get thumbnails generated automatically and search the gallery.

> 🎓 **University project.** This was built for the *Server-Side Web Application Development*
> course. The goal was to build the whole request cycle by hand: front controller, routing,
> controllers, models, views, sessions, file uploads and image processing, without a framework.

![Gallery](docs/screenshots/gallery.jpg)

| Photo detail | Search |
|---|---|
| ![Photo detail](docs/screenshots/photo.jpg) | ![Search results](docs/screenshots/search.jpg) |

## Features

- **User accounts:** sign up with an optional profile photo, log in/out, edit the profile.
  Passwords are hashed with bcrypt (`password_hash`).
- **Photo uploads** over AJAX (`fetch` + `FormData`) with drag and drop, live preview and
  server-side validation (real image check, MIME type, size and dimensions).
- **Automatic thumbnails** (200×125, aspect ratio kept) and profile avatars made with **PHP GD**.
- **Public and private photos:** private photos are only visible to their owner.
- **Search** by title or description, plus an **advanced search** that combines title,
  description, author and date.
- **Paginated gallery**, view counter, "My Photos" page and photo deletion by the owner.
- Responsive layout with plain CSS (CSS variables, Grid and Flexbox).

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 7.4+ (works on PHP 8.x), no framework |
| Database | MongoDB + [`mongodb/mongodb`](https://github.com/mongodb/mongo-php-library) library |
| Image processing | PHP GD extension |
| Frontend | HTML, CSS, vanilla JavaScript, Font Awesome |
| Web server | Apache (`mod_rewrite`) or PHP's built-in server |

## Architecture

Every request goes through a single entry point, `index.php` (**front controller**), which maps the
URL `/{controller}/{action}` to a controller method:

```
Browser ──► index.php (front controller + router)
                 │   /gallery/upload  →  GalleryController::upload()
                 ▼
            Controller ──► Model (PhotoModel / UserModel) ──► MongoDB
                 │
                 ▼
            View (app/views/*.php) rendered inside layouts/template.php
```

- **Controllers** (`app/controllers`) read the request, check the session and choose a view.
- **Models** (`app/models`) contain every database query; controllers never talk to MongoDB directly.
- **Services** (`lib/`) hold reusable logic: input validation and image processing.
- **Views** (`app/views`) only render data and escape every value with `htmlspecialchars`.

### Project structure

```
├── index.php                 # Front controller and router
├── config/db_connection.php  # MongoDB connection (settings via environment variables)
├── app/
│   ├── controllers/          # GalleryController, UserController, SearchController
│   ├── models/               # PhotoModel, UserModel
│   └── views/                # Page templates + shared layout
├── lib/
│   ├── validation_service.php
│   └── image_processor.php   # Thumbnails and resizing with GD
├── public/
│   ├── assets/               # style.css, script.js
│   ├── images/               # Uploaded photos + thumbnails/ (not versioned)
│   └── profilesfoto/         # Profile photos + thumbnails/ (not versioned)
└── init_db.js                # Creates collections and indexes
```

### Data model

Two MongoDB collections, created with their indexes by `init_db.js`:

- **`users`**: `login` (unique), `email` (unique), `password` (bcrypt hash), `full_name`,
  `profile_photo`, `profile_thumbnail`, `registration_date`, `last_login`, `is_active`
- **`photos`**: `title`, `description`, `filename`, `thumbnail`, `user_id`, `user_login`,
  `is_public`, `upload_date`, `views`, `likes` (text index on title/description, plus indexes
  on `user_id`, `is_public` and `upload_date`)

### Routes

| Route | Description |
|---|---|
| `GET /` | Public gallery (paginated) |
| `GET /gallery/view?id=…` | Photo detail |
| `GET /gallery/upload` · `POST /gallery/processUpload` | Upload form · AJAX upload (JSON) |
| `GET /gallery/myPhotos` | Photos of the logged-in user |
| `POST /gallery/delete` | Delete a photo you own (JSON) |
| `GET /search?q=…&type=title\|description` | Simple search |
| `GET /search/advanced` | Advanced search form |
| `GET /search/ajax?q=…` | Search API used for autocomplete (JSON) |
| `/user/login`, `/user/register`, `/user/logout`, `/user/profile` | Account pages |

## Running it locally

**Requirements:** PHP 7.4+ with the `gd` and `mongodb` extensions, [Composer](https://getcomposer.org/)
and a MongoDB server.

```bash
# 1. Start MongoDB (Docker is the quickest way)
docker run -d --name gallery-mongo -p 27017:27017 mongo:8

# 2. Install the PHP MongoDB extension if you don't have it yet
#    (then add "extension=mongodb.so" to php.ini)
pecl install mongodb

# 3. Install the PHP dependencies
composer install

# 4. Create the collections and indexes
docker exec -i gallery-mongo mongosh < init_db.js

# 5. Start the app
php -S localhost:8000
```

Then open <http://localhost:8000>, create an account and upload a photo.

The connection uses `localhost:27017` and the `web_gallery` database by default. You can change
it with the `MONGODB_HOST`, `MONGODB_PORT`, `MONGODB_DATABASE`, `MONGODB_USERNAME` and
`MONGODB_PASSWORD` environment variables.

**With Apache:** point the `DocumentRoot` to the project folder and enable `mod_rewrite`. The
included `.htaccess` files send every request to `index.php` and block direct access to
`app/`, `config/` and `lib/`. The app expects to be served from the root of its (virtual) host.

## Security

- Passwords are stored as bcrypt hashes, and the session ID is regenerated on login.
- Uploaded files must be real JPEG/PNG/GIF images. They get a random name, and their extension comes
  from the detected image type, never from the uploaded file name.
- Search terms are escaped before they go into MongoDB regular expressions.
- All output in the views is escaped to prevent XSS.
- Private photos and owner-only actions (delete, edit profile) are checked on the server.

## Changes made after the course

Before publishing this project I reviewed and tested the code, translated it from Spanish to
English and fixed several bugs (see the commit history):

- The router broke when the app was served from the web root, and it treated query strings as
  part of the action name.
- The Composer autoloader was never loaded.
- Uploads with an unchecked "public" box were saved as public.
- PHP 8.1+ deprecation notices corrupted the JSON response of the upload endpoint.
- The advanced search form was not connected to any backend logic.
- Several pages used CSS classes that were never defined.
- Added the security fixes listed above: file extension check, regex escaping, server-side
  validation and session regeneration.

## Known limitations

- There is no CSRF protection on the forms yet.
- The "likes" counter, "Remember me" and "Forgot your password?" are placeholders in the UI only.
- There are no automated tests.
