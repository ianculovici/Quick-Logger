<?php

declare(strict_types=1);

/**
 * Lightweight, zero-dependency logger class for PHP 8+ with sprintf formatting.
 *
 * Examples:
 *   $log = new QuickLogger('/opt/log/application.log', 'INFO');
 *   $log->info('Connection details: Host: %s, User: %s, Port: %d', $host, $user, $port);
 *   $log->error('Fatal error! Exiting...');
 *
 * @author ianculovici
 */
class QuickLogger
{
    private const LOG_LEVELS = [
        'OFF', 'FATAL', 'ERROR', 'WARN', 'INFO', 'DEBUG', 'TRACE', 'ALL',
    ];

    private string $level = 'WARN';
    /** @var resource|null */
    private $output = null;
    private bool $includeDate = true;

    public function __construct(
        string $logfile = '',
        string $level = 'WARN',
        bool $includeDate = true
    ) {
        $this->setLevel($level);
        $this->includeDate = $includeDate;

        if ($logfile !== '') {
            $dir = dirname($logfile);
            if ($dir !== '' && $dir !== '.' && !is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    throw new RuntimeException("Unable to create log directory: {$dir}");
                }
            }
            $handle = fopen($logfile, 'a');
            if ($handle === false) {
                throw new RuntimeException("Unable to open log file: {$logfile}");
            }
            $this->output = $handle;
        }
    }

    public function __destruct()
    {
        $this->close();
    }

    public function close(): void
    {
        if (is_resource($this->output)) {
            fclose($this->output);
            $this->output = null;
        }
    }

    public function setLevel(string $level): void
    {
        $normalized = strtoupper($level);
        if (!in_array($normalized, self::LOG_LEVELS, true)) {
            throw new InvalidArgumentException("Invalid log level: {$level}");
        }
        $this->level = $normalized;
    }

    public function getLevel(): string
    {
        return $this->level;
    }

    public function log(string $messageLevel, string $format, mixed ...$args): void
    {
        $normalized = strtoupper($messageLevel);
        $msgRank = array_search($normalized, self::LOG_LEVELS, true);
        if ($msgRank === false) {
            $format = "INVALID LEVEL ({$messageLevel}): {$format}";
            $normalized = 'ERROR';
            $msgRank = 2;
        }

        $thresholdRank = array_search($this->level, self::LOG_LEVELS, true);
        if ($msgRank > $thresholdRank) {
            return;
        }

        $body = $args === [] ? $format : vsprintf($format, $args);
        $body = str_replace('%n', PHP_EOL, $body);

        $prefix = $this->includeDate
            ? (new DateTimeImmutable())->format('Y-m-d H:i:s.u') . ' - '
            : '';
        $line = sprintf('%s%-5s: %s', $prefix, $normalized, $body);

        if (is_resource($this->output)) {
            fwrite($this->output, $line . PHP_EOL);
            fflush($this->output);
            return;
        }

        $errorRank = array_search('ERROR', self::LOG_LEVELS, true);
        if ($msgRank <= $errorRank && defined('STDERR')) {
            fwrite(STDERR, $line . PHP_EOL);
        } else {
            echo $line . PHP_EOL;
        }
    }

    public function fatal(string $format, mixed ...$args): void { $this->log('FATAL', $format, ...$args); }
    public function error(string $format, mixed ...$args): void { $this->log('ERROR', $format, ...$args); }
    public function warn(string $format, mixed ...$args): void  { $this->log('WARN',  $format, ...$args); }
    public function info(string $format, mixed ...$args): void  { $this->log('INFO',  $format, ...$args); }
    public function debug(string $format, mixed ...$args): void { $this->log('DEBUG', $format, ...$args); }
    public function trace(string $format, mixed ...$args): void { $this->log('TRACE', $format, ...$args); }
}
