
<?php
class Customer {
    private $first;
    private $last;
    private $accounts = [];

    public function __construct($first, $last, $accounts = []) {
        $this->first = $first;
        $this->last = $last;
        $this->accounts = $accounts;
    }

    public function fullname() {
        return $this->first . " " . $this->last;
    }

    public function acc() {
        return $this->accounts;
    }
}
?>

