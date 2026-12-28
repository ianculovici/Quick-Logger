# QuickLogger PHP Class

Lightweight, zero-dependency formatted logger class for PHP 8+ with `sprintf`-style formatting.

## Usage

### Interface

```php
class QuickLogger
{
    public function __construct(
        string $logFilename = '',
        string $loggingLevel = 'WARN',
        bool $hasDateTime = true
    );

    public function log(string $loggingLevel, string $format, mixed ...$parameters): void;
    public function fatal(string $format, mixed ...$parameters): void;
    public function error(string $format, mixed ...$parameters): void;
    public function warn(string $format, mixed ...$parameters): void;
    public function info(string $format, mixed ...$parameters): void;
    public function debug(string $format, mixed ...$parameters): void;
    public function trace(string $format, mixed ...$parameters): void;
    public function setLevel(string $level): void;
    public function getLevel(): string;
    public function close(): void;
}
```

Supported log levels (ascending verbosity):
`'OFF'`, `'FATAL'`, `'ERROR'`, `'WARN'`, `'INFO'`, `'DEBUG'`, `'TRACE'`, `'ALL'`

### Parameters

- **`logFilename`**: Path to the output log file (parent directories are created automatically). When `''`, `FATAL`/`ERROR` write to `STDERR` and other levels write to standard output.
- **`loggingLevel`**: Minimum severity threshold (default: `'WARN'`).
- **`hasDateTime`**: Prepends a 24-hour microsecond timestamp (`Y-m-d H:i:s.u`) when `true` (default: `true`).
- **`format`**: Standard PHP `sprintf` format string.

### Examples

```php
<?php
require_once __DIR__ . '/QuickLogger.class.php';

$fileLog = new QuickLogger('/opt/log/application.log', 'INFO');
$fileLog->info('Connection details: Host: %s, User: %s, Port: %d', $host, $user, $port);
$fileLog->error('Fatal error! Exiting...');
```
