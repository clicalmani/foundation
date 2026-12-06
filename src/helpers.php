<?php

use Carbon\Carbon;
use Clicalmani\Core\Collection\Collection;
use Clicalmani\Core\Resources\ViewInterface;
use Clicalmani\Core\Support\Facades\Arr;

if ( ! function_exists('app') ) {
    function app() : \Clicalmani\Core\Maker\Application {
        return \Clicalmani\Core\Maker\Application::getInstance();
    }
}

if ( ! function_exists( 'root_path' ) ) {

    /**
     * Get root path
     * 
     * @param ?string $path
     * @return string
     */
    function root_path(?string $path = '') {
        return app()->rootPath() . ($path ? DIRECTORY_SEPARATOR . trim($path, '/\\') : $path);
    }
}

if ( ! function_exists( 'app_path' ) ) {

    /**
     * Get App path
     * 
     * @param ?string $path
     * @return string
     */
    function app_path(?string $path = '') : string {
        return app()->appPath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'public_path' ) ) {

    /**
     * Get publi path
     * 
     * @param ?string $path
     * @return string
     */
    function public_path(?string $path = '') : string {
        return app()->publicPath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'bootstrap_path' ) ) {

    /**
     * Get bootstrap directory
     * 
     * @param ?string $path
     * @return string
     */
    function bootstrap_path(?string $path = '') : string {
        return app()->bootstrapPath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'routes_path' ) ) {

    /**
     * Get routes path
     * 
     * @param ?string $path
     */
    function routes_path(?string $path = '') : string {
        return app()->routesPath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'resources_path' ) ) {

    /**
     * Get resources path
     * 
     * @param ?string $path
     * @return string
     */
    function resources_path(?string $path = '') : string {
        return app()->resourcesPath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'storage_path' ) ) {

    /**
     * Get storage path
     * 
     * @param ?string $path
     * @return string
     */
    function storage_path(?string $path = '') : string {
        return app()->storagePath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'config_path' ) ) {

    /**
     * Get config path
     * 
     * @param ?string $path
     * @return string
     */
    function config_path(?string $path = '') : string {
        return app()->configPath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'database_path' ) ) {

    /**
     * Get database path
     * 
     * @param ?string $path
     * @return string
     */
    function database_path(?string $path = '') : string {
        return app()->databasePath( trim($path, '/\\') );
    }
}

if ( ! function_exists( 'view' ) ) {

    /**
     * Render a template view
     * 
     * @param string $template Template name
     * @param ?array $vars Variables
     * @return \Clicalmani\Core\Resources\ViewInterface
     */
    function view(string $template, ?array $vars = []) : \Clicalmani\Core\Resources\ViewInterface {
        return new \Clicalmani\Core\Resources\View($template, $vars);
    }
}

if ( ! function_exists( 'client_url' ) ) {

    /**
     * Returns the client url
     * 
     * @return string
     */
    function client_url() : string {
        return \Clicalmani\Core\Support\Facades\Route::uri() ?? $_SERVER['REQUEST_URI'] ?? '';
    }
}

if ( ! function_exists( 'csrf_token' ) ) {

    /**
     * Get CSRF token
     * 
     * @return mixed
     */
    function csrf_token() : mixed {
        return isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : null;
    }
}

if ( ! function_exists( 'env' ) ) {

    /**
     * Get env value
     * 
     * @param string $key Env key
     * @param ?string $default Default value if key does not exists.
     * @return mixed
     */
    function env(string $key, ?string $default = '') : mixed {
        return isset($_ENV[$key]) ? $_ENV[$key]: $default;
    }
}

if ( ! function_exists( 'assets' ) ) {

    /**
     * Get asset
     * 
     * @param ?string $path Asset path
     * @return string
     */
    function assets(?string $path = '/') : string {
        $app_url = app()->getUrl($path);
        $protocol = '';
        if (preg_match('/^http/', $app_url) == false) {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || @$_SERVER['SERVER_PORT'] === 443) ? 'https://': 'http://';
        }
        return $protocol.$app_url;
    }
}

if ( ! function_exists( 'password' ) ) {

    /**
     * Create a password hash
     * 
     * @param string $password Password to hash
     * @return string
     */
    function password(string $password) : string {
        return \Clicalmani\Core\Auth\EncryptionServiceProvider::password($password);
    }
}

if ( ! function_exists( 'create_parameters_hash' ) ) {

    /**
     * Create parameters hash
     * 
     * @param array $parameters
     * @return string
     */
    function create_parameters_hash(array $parameters) : string {
        return (new \Clicalmani\Core\Http\Request)->createParametersHash($parameters);
    }
}

if ( ! function_exists( 'temp_dir' ) ) {

    /**
     * Get temp dir
     * 
     * @param ?string $path
     * @return string
     */
    function temp_dir(?string $path = '/') : string {

        if ( function_exists( 'sys_get_temp_dir' ) ) {

            $temp = sys_get_temp_dir();

            if ( @is_dir( $temp ) ) {
                return $temp . $path;
            }
        }

        $temp = ini_get( 'upload_tmp_dir' );

        if ( @is_dir( $temp ) ) {
            return $temp . $path;
        }

        return "/tmp$path";
    }
}

if ( ! function_exists('request') ) {

    /**
     * Get request param
     * 
     * @param ?string $param
     * @return mixed
     */
    function request(): ?\Clicalmani\Core\Http\RequestInterface {
        return \Clicalmani\Core\Http\Request::current();
    }
}

/**
 * Do a redirect
 * 
 * @return \Clicalmani\Core\Http\RedirectInterface
 */
function redirect(string $uri = '/', int $status = 302) : \Clicalmani\Core\Http\RedirectInterface {
    return new \Clicalmani\Core\Http\Redirect($uri, $status);
}

/**
 * Do a redirect back
 * 
 * @return \Clicalmani\Core\Http\RedirectInterface
 */
function back() : \Clicalmani\Core\Http\RedirectInterface {
    return redirect()->back();
}

if ( ! function_exists('response') ) {

    /**
     * Returns the response instance
     * 
     * @return \Clicalmani\Core\Http\ResponseInterface
     */
    function response(?string $message = '', int $status = 200) : \Clicalmani\Core\Http\ResponseInterface
    {
        $response = app()->response;

        if ('' !== $message) {
            $response->setMessage($message);
        }

        if (200 !== $status) {
            $response->status($status);
        }

        return $response;
    }
}

if ( ! function_exists('route') ) {

    /**
     * Do route
     * 
     * @param mixed ...$args
     * @return mixed
     */
    function route(mixed ...$args) : mixed {
        return \Clicalmani\Core\Support\Facades\Route::resolve(...$args);
    }
}

if ( ! function_exists('current_route') ) {

    /**
     * Current route
     * 
     * @return ?\Clicalmani\Routing\Factory\RouteInterface|null
     */
    function current_route() : ?\Clicalmani\Routing\Factory\RouteInterface {
        return \Clicalmani\Core\Support\Facades\Route::current();
    }
}

if ( ! function_exists('collection') ) {

    /**
     * Create a collection
     * 
     * @return \Clicalmani\Core\Collection\Collection
     */
    function collection($items = []) : \Clicalmani\Core\Collection\Collection {
        return new \Clicalmani\Core\Collection\Collection( $items );
    }
}

if ( ! function_exists('collect') ) {

    /**
     * Alias of collection
     * 
     * @return \Clicalmani\Core\Collection\CollectionInterface
     */
    function collect($items = []) {
        return collection($items);
    }
}

if ( ! function_exists('db') ) {

    /**
     * Database
     * 
     * @return \Clicalmani\Core\Collection\CollectionInterface
     */
    function db() : \Clicalmani\Core\Acme\Database {
        return container()->get('database');
    }
}

if ( ! function_exists('sanitize_attribute') ) {

    /**
     * Sanitize attribute
     * 
     * @param string $attr
     * @return mixed
     */
    function sanitize_attribute($attr) : mixed {
        return preg_replace('/[^0-9a-z-_]+/', '', $attr);
    }
}

if ( ! function_exists('now') ) {

    /**
     * Get current date
     * 
     * @param ?string $time_zone
     * @return \Carbon\Carbon
     */
    function now(?string $time_zone = 'Africa/Porto-Novo') : Carbon
    {
        return \Carbon\Carbon::now($time_zone);
    }
}

if ( ! function_exists('slugify') ) {

    /**
     * Slugify a string
     * 
     * @param string $str
     * @return string
     */
    function slugify(string $str, string $default = '') : string {
        return \Clicalmani\Core\Support\Facades\Str::slug($str, $default);
    }
}

if ( ! function_exists('recursive_unlink') ) {

    /**
     * Unlink path
     * 
     * @param string $path
     * @return bool True on success, false on failure.
     */
    function recursive_unlink(string $path) : bool {
	
	    if (is_dir($path) === true) {
		
		    $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path), 
                \RecursiveIteratorIterator::CHILD_FIRST
            );
			
			foreach ($files as $file) {
			    
				if (in_array($file->getBaseName(), array('.', '..')) !== true) {
				    
					if ($file->isDir() === true) { 
					    
						@ rmdir($file->getPathName());
					} elseif (($file->isFile() === true) || ($file->isLink() === true)) {
					    
						@ unlink($file->getPathName());
					}
				}
			}
			
			return @ rmdir($path);
		} elseif ((is_file($path) === true) || (is_link($path) === true)) {
		    
			return @ unlink($path);
		}
		
		return false;
	}
}

if ( ! function_exists('with') ) {

    /**
     * Return the given value or pass it to a callback.
     * 
     * @param mixed $value
     * @param ?callbable $callback
     * @return mixed
     */
    function with(mixed $value, ?callable $callback = null) : mixed {
        return is_null($callback) ? $value: $callback($value);
    }
}

if ( ! function_exists('instance') ) {
    /**
     * Class instance creator
     * 
     * @template T
     * @param class-string<T> $class
     * @param ?callable $callback A callback function that receive an instance of the class as it's first argument.
     * @return T
     */
    function instance(string $class, ?callable $callback = null, mixed ...$args): mixed
    {
        $instance = new $class( ...$args );
        if ($callback) $callback($instance);
        return $instance;
    }
}

if ( ! function_exists('isConsoleMode') ) {

    /**
     * Verify if console mode is active
     * 
     * @return bool
     */
    function isConsoleMode() : bool {
        return defined('TEST_ENV') || (defined('CONSOLE_MODE_ACTIVE') && CONSOLE_MODE_ACTIVE);
    }
}

if ( ! function_exists('tap') ) {

    /**
     * Call the given closure with the given value and then return the value.
     * 
     * @param mixed $value
     * @param callable $callback
     * @return mixed
     */
    function tap(mixed $value, callable $callback) : mixed {
        $callback($value);
        return $value;
    }
}

if ( ! function_exists('value') ) {

    /**
     * Call a value with given parameter or return the value.
     * 
     * @param mixed $value
     * @param mixed $param
     * @return mixed
     */
    function value(mixed $value, mixed $param = null) {
        if ( ! is_callable($value) ) return $value;
        if ( $param ) return $value($param);
        return $value();
    }
}

if ( ! function_exists('call') ) {

    /**
     * Call a value with specified arguments.
     * 
     * @param callable $value
     * @param mixed ...$args
     * @return mixed
     */
    function call(mixed $value, mixed ...$args) : mixed {
        return $value( ...$args );
    }
}

if ( ! function_exists('nocall') ) {

    /**
     * Return a value without calling it.
     * 
     * @param mixed $value
     * @return mixed
     */
    function nocall(mixed $fn) : mixed {
        return $fn;
    }
}

if ( ! function_exists('faker') ) {
    function faker() {
        return new \Clicalmani\Database\Faker\Faker;
    }
}

if ( ! function_exists('xdt') ) {

    /**
     * Create a new XDT object.
     * 
     * @return \Clicalmani\XPower\XDT
     */
    function xdt() {
        return new \Clicalmani\XPower\XDT;
    }
}

if ( ! function_exists('token') ) {

    /**
     * Generate a token
     * 
     * @param mixed $jti
     * @param ?int $seconds Expiration time clain in seconds
     * @return string
     */
    function token(mixed $jti, ?int $seconds = null) : string {
        $auth = new \Clicalmani\Core\Auth\AuthServiceProvider;
        $auth->setJti($jti);
        if ($seconds) $auth->setExpiration($seconds);
        return $auth->generateToken();
    }
}

if ( ! function_exists('get_payload') ) {

    /**
     * Get payload
     * 
     * @param string $token
     * @return mixed
     */
    function get_payload(string $token) : mixed {
        return with ( new \Clicalmani\Core\Auth\AuthServiceProvider )->verifyToken($token);
    }
}

if ( ! function_exists('bearerToken') ) {

    /**
     * Get payload
     * 
     * @param string $token
     * @return mixed
     */
    function bearerToken() : mixed {
        return with ( new \Clicalmani\Core\Http\Request )->bearerToken();
    }
}

if ( ! function_exists('tree') ) {

    /**
     * Flaten a tree
     * 
     * @param iterable $iterable
     * @param callable $callback
     * @return mixed
     */
    function tree(iterable|\Clicalmani\Core\Collection\CollectionInterface $iterable, callable $callback) : mixed {
        $ret = [];
        foreach ($iterable as $item) {
            $ret[] = $item;
            $ret = array_merge($ret, [...tree($callback($item), $callback)]);
        }

        return $ret;
    }
}

if ( ! function_exists('jwt') ) {

    /**
     * Create a JWT object. 
     * 
     * @param ?string $jti
     * @param mixed $expiry
     * @return \Clicalmani\Core\Auth\JWT
     */
    function jwt(?string $jti = null, mixed $expiry = 1) {
        return new \Clicalmani\Core\Auth\AuthServiceProvider($jti, $expiry);
    }
}

if ( ! function_exists('encrypt') ) {

    /**
     * Encrypt a value
     * 
     * @param string $value
     * @return mixed
     */
    function encrypt(string $value) : mixed {
        return \Clicalmani\Core\Auth\EncryptionServiceProvider::encrypt($value);
    }
}

if ( ! function_exists('decrypt') ) {

    /**
     * Decrypt a value
     * 
     * @param string $value
     * @return mixed
     */
    function decrypt(string $value) : mixed {
        return \Clicalmani\Core\Auth\EncryptionServiceProvider::decrypt($value);
    }
}

if ( ! function_exists('verify_token') ) {
    function verify_token(string $token) : mixed 
    {
        return with (new \Clicalmani\Core\Auth\AuthServiceProvider)->verifyToken($token);
    }
}

if ( ! function_exists('logger') ) {
    function logger() 
    {
        return new \Clicalmani\Core\Acme\Logger;
    }
}

if ( ! function_exists('config') ) {
    function config(?string $key = null, $default = null) : mixed
    {
        return \Clicalmani\Core\Support\Facades\Config::get($key, $default);
    }
}

if ( ! function_exists('abort') ) {
    function abort(int $status, ?string $message = '') : never
    {
        (new \Clicalmani\Core\Http\Response(
            $message,
            $status,
        ))->withBody(new \Clicalmani\Psr\NonBufferedBody)->sendStatus($status);
    }
}

if (! function_exists('get_data')) {
    /**
     * Get an item from an array or object using "dot" notation.
     *
     * @param  mixed  $target
     * @param  string|array|int|null  $key
     * @param  mixed  $default
     * @return mixed
     */
    function get_data($target, $key, $default = null)
    {
        if (is_null($key)) {
            return $target;
        }

        $key = is_array($key) ? $key : explode('.', $key);
        
        foreach ($key as $i => $segment) {
            unset($key[$i]);
            
            if (is_null($segment)) {
                return $target;
            }

            if ($segment === '*') {
                if ($target instanceof Collection) {
                    $target = $target->all();
                } elseif (! is_iterable($target)) {
                    return value($default);
                }

                $result = [];

                foreach ($target as $item) {
                    $result[] = get_data($item, $key);
                }

                return in_array('*', $key) ? Arr::collapse($result) : $result;
            }

            $segment = match ($segment) {
                '\*' => '*',
                '\{first}' => '{first}',
                '{first}' => array_key_first(is_array($target) ? $target : (new Collection($target))->all()),
                '\{last}' => '{last}',
                '{last}' => array_key_last(is_array($target) ? $target : (new Collection($target))->all()),
                default => $segment,
            };
            
            if (Arr::accessible($target) && Arr::exists($target, $segment)) {
                $target = $target[$segment];
            } elseif (is_object($target) && isset($target->{$segment})) {
                $target = $target->{$segment};
            } else {
                return value($default);
            }
        }
        
        return $target;
    }
}

if ( ! function_exists('set_data') ) {
    /**
     * Définit une valeur dans un tableau (ou un objet) en utilisant la notation par points.
     *
     * @param  mixed  &$target  Le tableau (ou l'objet) à modifier (passé par référence)
     * @param  string|array|null  $key  La clé (ex: 'users.{first}.name')
     * @param  mixed  $value  La valeur à définir
     * @return void
     */
    function set_data(&$target, $key, $value): void
    {
        if (is_null($key)) {
            $target = $value;
            return;
        }

        $keys = is_array($key) ? $key : explode('.', (string) $key);

        if (empty($keys)) {
            $target = $value;
            return;
        }

        $segment = array_shift($keys);

        // --- LOGIQUE DU WILDCARD (*) ---
        if ($segment === '*') {
            if (is_iterable($target)) {
                foreach ($target as &$item) {
                    set_data($item, $keys, $value);
                }
                unset($item); // On brise la référence
            }
            return;
        }

        // --- LOGIQUE DES CLÉS DYNAMIQUES ({first}, {last}) ---
        if (is_array($target)) {
            if ($segment === '{first}') {
                $segment = array_key_first($target);
            } elseif ($segment === '{last}') {
                $segment = array_key_last($target);
            }
        }

        // --- AFFECTATION FINALE ---
        if (empty($keys)) {
            if (is_array($target)) {
                $target[$segment] = $value;
            } elseif (is_object($target)) {
                $target->$segment = $value;
            }
            return;
        }

        // --- DESCENTE : cas tableau ---
        if (is_array($target)) {
            // Les éléments d'un tableau PHP natif sont de vrais emplacements
            // mémoire : la récursion par référence y est fiable.
            if (!isset($target[$segment]) || !is_array($target[$segment])) {
                $target[$segment] = [];
            }
            set_data($target[$segment], $keys, $value);
            return;
        }

        // --- DESCENTE : cas objet ---
        if (is_object($target)) {
            // ATTENTION : on ne peut PAS recurser par référence directement sur
            // $target->$segment si la propriété est virtuelle (résolue via
            // __get()/__set()/__isset() — le cas de tout modèle Elegant/Entity
            // de cet ORM). PHP ne sait prendre une vraie référence que sur un
            // emplacement mémoire réel ; sur une propriété magique, la
            // "référence" porterait sur une copie déconnectée, et la mutation
            // ne serait jamais réécrite via __set(). On lit donc explicitement,
            // on mute une variable locale, puis on réécrit explicitement — fiable
            // que la propriété soit réelle ou magique.
            $nested = isset($target->$segment) ? $target->$segment : null;

            if (!is_array($nested)) {
                $nested = [];
            }

            set_data($nested, $keys, $value);

            $target->$segment = $nested;
        }
    }
}

function session(?string $name = null, mixed $value = null) {
    return new \Clicalmani\Core\Http\Session($name, $value);
}

if (!function_exists('auth')) {
    function auth()
    {
        return \Clicalmani\Core\Http\Request::current()?->user() ?? null;
    }
}

if ( !function_exists('inertia') ) {
    function inertia(string $component, array $props = []) {
        return \Inertia\Inertia::render($component, $props);
    }
}

if ( !function_exists('cookie') ) {
    function cookie(?string $name = null, ?string $value = null, ?int $expiry = 0, ?string $path = '/'): \Clicalmani\Core\Http\Cookie {
        return new \Clicalmani\Core\Http\Cookie($name, $value, $expiry, $path);
    }
}

if ( ! function_exists('mailer') ) {
    function mailer() : ?\Clicalmani\Core\Mail\Email {
        return \Clicalmani\Core\Acme\Container::getInstance()->get("mail.simple");
    }
}

if ( ! function_exists('class_basename') ) {
    function class_basename(object|string $class) {
        $class = is_object($class) ? get_class($class) : $class;
        $lastSeparator = strrpos($class, '\\');

        if ($lastSeparator === false) {
            return $class;
        }
        
        return substr($class, $lastSeparator + 1);
    }
}

if ( ! function_exists('container') ) {
    /**
     * Application container
     * 
     * @return \Clicalmani\Core\Acme\Container
     */
    function container()
    {
        return \Clicalmani\Core\Acme\Container::getInstance();
    }
}

if (! function_exists('cache')) {
    /**
     * Access the Tonka Cache System
     * 
     * @param string|null $key
     * @param mixed $default
     * @return mixed|\Symfony\Component\Cache\Adapter\AdapterInterface
     */
    function cache(?string $store = null): \Clicalmani\Core\Cache\CacheStore
    {
        return container()->get('cache')->store($store);
    }
}

if (! function_exists('storage')) {
    /**
     * Access the Tonka Filesystem
     * 
     * @return \Clicalmani\Core\Acme\StorageManager
     */
    function storage(?string $disk = null)
    {
        /** @var \Clicalmani\Core\Acme\StorageManager $manager */
        $manager = container()->get('storage');
        return $manager->drive($disk);
    }
}

if (! function_exists('event')) {
    /**
     * Dispatch un événement système ou applicatif
     */
    function event(object $event, ?string $name = null): object
    {
        return container()->get('events.discovery')->dispatch($event, $name);
    }
}

if (! function_exists('bus')) {
    function bus(): \Symfony\Component\Messenger\MessageBusInterface
    {
        return container()->get('messenger');
    }
}

if (! function_exists('enc')) {
    /**
     * Encryption provider
     * 
     * @return \Clicalmani\Core\Auth\EncryptionServiceProvider
     */
    function enc(): \Clicalmani\Core\Auth\EncryptionServiceProvider {
        return container()->get('encryption');
    }
}

if (! function_exists('metrics')) {
    function metrics(?string $method = null, mixed ...$args)
    {
        $manager = \Clicalmani\Core\Support\Facades\Metrics::getFacadeRoot();

        return $method === null
            ? $manager
            : $manager->{$method}(...$args);
    }
}

if (! function_exists('db_profile')) {
    function db_profile(): \Clicalmani\Database\Profiling\QueryProfiler
    {
        return app()->getContainer()->get('query_profiler');
    }
}

if (! function_exists('queue')) {
    function queue(): \Clicalmani\Queue\QueueManager
    {
        return app()->getContainer()->get('queue.manager');
    }
}