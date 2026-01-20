<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SessionFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param array|null $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Ensure session is started
        $session = \Config\Services::session();
        
        // Log session status for debugging
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'Session Filter - Session ID: ' . session_id());
            log_message('debug', 'Session Filter - Logged in: ' . (session()->get('logged_in') ? 'true' : 'false'));
        }
        
        // Prevent session from expiring too quickly
        if (session()->get('logged_in')) {
            // Extend session lifetime
            session()->set('last_activity', time());
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * that was sent back to the client, based on the request
     * that was received.
     *
     * @param array|null $arguments
     *
     * @return void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void
    {
        // Ensure session data is saved
        $session = \Config\Services::session();
        
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'Session Filter - Session data saved');
        }
    }
}
