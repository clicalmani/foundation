<?php
namespace Clicalmani\Core\Routing\Exceptions;

/**
 * Class RouteNotFoundException
 * 
 * @package Clicalmani\Route
 * @author @clicalmani
 */
class RouteNotFoundException extends \Exception 
{
	private const MIME_TYPES = [
		'css'   => 'text/css; charset=UTF-8',
		'js'    => 'text/javascript; charset=UTF-8',
		'mjs'   => 'text/javascript; charset=UTF-8',
		'json'  => 'application/json; charset=UTF-8',
		'map'   => 'application/json; charset=UTF-8',
		'html'  => 'text/html; charset=UTF-8',
		'htm'   => 'text/html; charset=UTF-8',
		'txt'   => 'text/plain; charset=UTF-8',
		'xml'   => 'application/xml; charset=UTF-8',
		'svg'   => 'image/svg+xml',
		'png'   => 'image/png',
		'jpg'   => 'image/jpeg',
		'jpeg'  => 'image/jpeg',
		'gif'   => 'image/gif',
		'webp'  => 'image/webp',
		'avif'  => 'image/avif',
		'ico'   => 'image/x-icon',
		'woff'  => 'font/woff',
		'woff2' => 'font/woff2',
		'ttf'   => 'font/ttf',
		'otf'   => 'font/otf',
		'eot'   => 'application/vnd.ms-fontobject',
		'pdf'   => 'application/pdf',
		'wasm'  => 'application/wasm',
	];

	public function __construct(?string $route = ''){
		parent::__construct("Route $route Not Found");

		$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
		$public = realpath(root_path('/public'));
		$file = $public
			? realpath($public . DIRECTORY_SEPARATOR . ltrim($path, '/'))
			: false;

		if (
			$file
			&& is_file($file)
			&& str_starts_with($file, $public . DIRECTORY_SEPARATOR)
		) {
			$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
			$mime = self::MIME_TYPES[$extension] ?? null;

			if (!$mime && function_exists('finfo_open')) {
				$mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file) ?: null;
			}

			$mime ??= 'application/octet-stream';

			if (!headers_sent()) {
				http_response_code(200);
				header('Content-Type: ' . $mime);
				header('Content-Length: ' . filesize($file));
				header('X-Content-Type-Options: nosniff');
			}

			if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
				readfile($file);
			}

			exit;
		}

		response()->notFound();
	}
}
