GOODEARTH PHASE 7/8 FUNCTIONAL TESTS + UI UPGRADE

1. BACK UP YOUR WORKING PROJECT FIRST (from PowerShell):
   cd "D:\My projects"
   tar.exe -a -cf "GoodEarth_pre_UI_backup.zip" "GoodEarth"

2. EXTRACT THIS ZIP TO A SEPARATE FOLDER. Do NOT blindly replace the whole Laravel project.
   Copy the included files into the matching paths under D:\My projects\GoodEarth.
   IMPORTANT: Existing app/Http/Controllers, routes/web.php, .env, database and uploaded images
   must remain intact.

3. EXISTING ROUTE ADJUSTMENT (routes/web.php):
   Replace only the body of the GET / home route with:
   Route::get('/', function () {
       return view('home', [
           'featuredProperties' => \App\Models\Property::with('user')->latest()->take(6)->get(),
       ]);
   })->name('home');
   Leave all other auth/property/wishlist routes in place.

4. WISHLIST REQUIRED: routes wishlist.index/store/destroy and WishlistController must exist.
   If Phase 7 has not been completed, implement it first from ChatGPT instructions.

5. This upgrade uses an ordinary public CSS file, no npm build needed:
   public/css/goodearth.css
   and Bootstrap via CDN (requires internet). All images are your own uploaded photos.

6. IMPORTANT: Tests use RefreshDatabase with your testing connection.
   NEVER run tests against your production or normal goodearth_db database.
   Use a separate SQLite in-memory database:

   PowerShell:
   $env:DB_CONNECTION='sqlite'
   $env:DB_DATABASE=':memory:'
   php artisan test --filter=GoodEarth
   Remove-Item Env:DB_CONNECTION
   Remove-Item Env:DB_DATABASE

   Better permanent solution: set .env.testing with an isolated test database.
   Check php artisan about --only=drivers if concerned about database driver.
   Tests use Storage::fake('public') for upload, avoiding real image directories.
   Note that this test suite may reveal actual bugs; results are not pre-verified.

7. Verify routes and views:
   php artisan optimize:clear
   php artisan route:list
   php artisan serve --host=127.0.0.1 --port=8085
   Open http://127.0.0.1:8085/

8. Check each page on desktop and mobile:
   /, /dashboard, /properties, /my-listings, /properties/create,
   /wishlist and /properties/{id}

9. The package intentionally does NOT change your PHP controller code, database schema,
   registration/login pages, or existing application .env file.
