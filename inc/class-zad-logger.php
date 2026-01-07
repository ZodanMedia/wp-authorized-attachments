<?php
/**
 * Logger for protected download events.
 *
 * @package Zodan_Authorized_Downloads
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ZAD_Logger {

    const LOG_FILENAME = 'zodan-authorized-downloads.log';

    /**
     * Get path to log file (inside uploads directory).
     */
    public static function get_log_file_path() {
        $upload_dir = wp_upload_dir();
        $base = trailingslashit( $upload_dir['basedir'] ) . 'zad-logs/';

        if ( ! file_exists( $base ) ) {
            wp_mkdir_p( $base );
        }

        return $base . self::LOG_FILENAME;
    }

    /**
     * Append a line to the log file.
     */
    public static function log( $message ) {

        $file = self::get_log_file_path();

        // Create log file if not exists
        if ( ! file_exists( $file ) ) {
            file_put_contents( $file, '' );
        }

        $timestamp = gmdate( 'Y-m-d H:i:s' );
        $line      = "[$timestamp] $message" . PHP_EOL;
        file_put_contents( $file, $line, FILE_APPEND | LOCK_EX );
    }

    /**
     * Clear the log file.
     */
    public static function clear_log() {
        $file = self::get_log_file_path();
        file_put_contents( $file, '' ); // overwrite with empty
    }

    /**
     * Get log file size (formatted).
     */
    public static function get_log_size_human() {
        $file = self::get_log_file_path();
        if ( ! file_exists( $file ) ) {
            return '0 KB';
        }
        $bytes = filesize( $file );
        return size_format( $bytes );
    }
}
