<?php
class Account {
    private $accnum;
    private $acctype;
    private $balance;

    public function __construct($accnum, $acctype, $balance) {
        $this->accnum = $accnum;
        $this->acctype = $acctype;
        $this->balance = $balance;
    }

    public function getAccNum() {
        return $this->accnum;
    }

    public function getAccType() {
        return $this->acctype;
    }

    public function getBalance() {
        return $this->balance;
    }
}
?>
