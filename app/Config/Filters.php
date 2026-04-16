<?php

namespace Config;

use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use App\Filters\Authorization;
use App\Filters\Authentication;
use App\Filters\ApiAuthFilter; 
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Config\Filters as BaseFilters;

class Filters extends BaseFilters
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        'isLoggedIn'    => Authentication::class,
        'isGranted'     => Authorization::class,
        'api_auth'      => ApiAuthFilter::class, 
    ];

    /**
     * List of special required filters.
     */
    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    /**
     * List of filter aliases that are always applied before and after every request.
     */
    public array $globals = [
        'before' => [
            /** * 'isLoggedIn' - Para sa Web (Browser).
             * Nilagyan natin ng 'api/v1/*' sa except list para hindi 
             * mag-redirect sa login page kapag gumagamit ng Postman.
             */
            'isLoggedIn' => ['except' => [
                '/', 
                'register', 
                'login', 
                'api/v1/*' // Pinayagan ang lahat ng API routes
            ]],
            
            /**
             * 'isGranted' - Role checker para sa Web.
             * In-exclude rin natin ang API routes dito.
             */
            'isGranted'  => ['except' => [
                '/', 'register', 'login', 'logout', 'blocked', 'about', 'contact', 
                'profile', 'profile/*', 'students', 'student/*', 
                'api/v1/*' // Pinayagan ang lahat ng API routes
            ]],
        ],
        'after' => [
            'toolbar',
        ],
    ];

    public array $methods = [];

    public array $filters = [];
}