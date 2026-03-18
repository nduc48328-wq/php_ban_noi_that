<?php
/**
 * Quick & Dirty SMTP Client for Gmail
 * Supports STARTTLS on port 587.
 */

class SmtpMailer {
    private $host;
    private $port;
    private $user;
    private $pass;
    private $debug = false;

    public function __construct($host, $port, $user, $pass) {
        $this->host = $host;
        $this->port = $port;
        $this->user = $user;
        // Gmail App Passwords often copied with spaces, strip them
        $this->pass = str_replace(' ', '', $pass);
    }

    public function send($to, $subject, $body, $fromName = 'Web Do Gia Dung') {
        $socket = fsockopen($this->host, $this->port, $errno, $errstr, 30);
        if (!$socket) {
            error_log("SMTP Connect Failed: $errstr ($errno)");
            return false;
        }

        // Helper to read server response
        $read = function() use ($socket) {
            $response = '';
            while ($str = fgets($socket, 515)) {
                $response .= $str;
                if (substr($str, 3, 1) == ' ') break;
            }
            if ($this->debug) error_log("SMTP READ: $response");
            return $response;
        };

        // Helper to write command
        $write = function($cmd) use ($socket) {
            if ($this->debug) error_log("SMTP WRITE: $cmd");
            fputs($socket, $cmd . "\r\n");
        };

        $read(); // banner

        // EHLO
        $write("EHLO " . gethostname());
        $read();

        // STARTTLS
        if ($this->port == 587) {
            $write("STARTTLS");
            $read();
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                error_log("SMTP TLS Failed");
                return false;
            }
            $write("EHLO " . gethostname());
            $read();
        }

        // AUTH LOGIN
        $write("AUTH LOGIN");
        $read();
        $write(base64_encode($this->user));
        $read();
        $write(base64_encode($this->pass));
        $res = $read();

        // Check auth success (235)
        if (strpos($res, '235') === false) {
            error_log("SMTP Auth Failed: $res");
            $write("QUIT");
            fclose($socket);
            return false;
        }

        // Mail transaction
        $write("MAIL FROM: <" . $this->user . ">");
        $read();
        $write("RCPT TO: <" . $to . ">");
        $read();
        $write("DATA");
        $read();

        // Headers & Body
        // Ensure UTF-8 Subject and Body
        $subject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <" . $this->user . ">\r\n";
        $headers .= "To: $to\r\n";
        $headers .= "Subject: $subject\r\n";

        $content = $headers . "\r\n" . $body . "\r\n.";
        
        $write($content);
        $res = $read();

        $success = (strpos($res, '250') !== false);
        
        $write("QUIT");
        fclose($socket);

        return $success;
    }
}
?>
