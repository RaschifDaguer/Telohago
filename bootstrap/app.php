<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Manejar excepción de autenticación - redirigir al login
        $exceptions->renderable(function (AuthenticationException $e, Request $request) {
            if (!$request->expectsJson()) {
                return redirect()->guest(route('login'));
            }
            return response()->json(['error' => 'Unauthenticated.'], 401);
        });
        
        // Otros errores - mostrar página de error simple
        $exceptions->renderable(function (Throwable $e, Request $request) {
            // Para peticiones JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ], 500);
            }
            
            // Para peticiones normales - mostrar error simple
            $html = '<!DOCTYPE html>
            <html>
            <head>
                <title>Error en la aplicación</title>
                <style>
                    body { font-family: monospace; padding: 20px; background: #f5f5f5; }
                    .error { background: #fff; border: 1px solid #ddd; padding: 20px; margin: 10px 0; border-radius: 5px; }
                    h1 { color: #d32f2f; margin-top: 0; }
                    .message { font-size: 16px; color: #333; padding: 10px; background: #f8f9fa; border-left: 4px solid #d32f2f; margin: 10px 0; }
                    .file-line { color: #666; font-size: 14px; margin: 10px 0; }
                    .trace { background: #f8f9fa; padding: 10px; overflow: auto; font-size: 12px; white-space: pre-wrap; }
                    hr { border: none; border-top: 1px solid #ddd; margin: 20px 0; }
                </style>
            </head>
            <body>
                <div class="error">
                    <h1>⚠️ Error en la aplicación</h1>
                    
                    <div class="message">
                        <strong>Mensaje:</strong> ' . htmlspecialchars($e->getMessage()) . '
                    </div>
                    
                    <div class="file-line">
                        <strong>Archivo:</strong> ' . htmlspecialchars($e->getFile()) . '<br>
                        <strong>Línea:</strong> ' . $e->getLine() . '
                    </div>
                    
                    <hr>
                    
                    <details>
                        <summary><strong>Ver traza completa</strong></summary>
                        <div class="trace">
                            ' . htmlspecialchars($e->getTraceAsString()) . '
                        </div>
                    </details>
                </div>
            </body>
            </html>';
            
            return response($html, 500);
        });
    })->create();