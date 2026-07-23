<?php
trait LoggerTrait {
    public function logAction($msg) {
        error_log("[INFO]: " . $msg);
    }
}
