<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Version_001 extends CI_Migration
{
    public function __construct($config = [])
    {
        parent::__construct($config);
    }

    public function up()
    {
        $this->users();
        $this->invoices();
        $this->invoicesItems();
    }

    public function down()
    {

    }

    /**
     * @return void
     */
    private function users(): void
    {
        $sql = "
ALTER TABLE users
    MODIFY column cpf varchar(15) NOT NULL DEFAULT '',
    MODIFY column address_zip varchar(10) NOT NULL DEFAULT '',
    MODIFY column address_street varchar(100) NOT NULL DEFAULT '',
    MODIFY column address_number int(11) NOT NULL DEFAULT 0,
    MODIFY column address_complement varchar(20) NOT NULL DEFAULT '',
    MODIFY column address_district varchar(60) NOT NULL DEFAULT '',
    MODIFY column address_city varchar(60) NOT NULL DEFAULT '',
    MODIFY column address_state varchar(2) NOT NULL DEFAULT '',

    MODIFY column `phone` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `mobilephone` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `last_activity` datetime NOT NULL DEFAULT NOW(),
    MODIFY column `last_login` datetime NOT NULL DEFAULT NOW(),

    MODIFY column `bank_code` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `bank_account` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `bank_account_digit` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `bank_agency` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `bank_agency_digit` varchar(20) NOT NULL DEFAULT '',
    MODIFY column `token_forgot` varchar(60) NOT NULL DEFAULT '',
    MODIFY column `token_forgot_timestamp` int(11) NOT NULL DEFAULT 0,
    
    MODIFY column `ban_description` varchar(200) NOT NULL DEFAULT '',
    MODIFY column `ganhos` float NOT NULL DEFAULT 0,
    MODIFY column `teto` float NOT NULL DEFAULT 0;
";

        $this->db->query($sql);
    }

    /**
     * @return void
     */
    private function invoices(): void
    {
        $sql = "
ALTER TABLE invoices
    MODIFY COLUMN `due_date` date NOT NULL DEFAULT 0,
    MODIFY COLUMN `payment_date` datetime NOT NULL DEFAULT 0,
    MODIFY COLUMN `payment_method` varchar(100) NOT NULL DEFAULT '',
    MODIFY COLUMN `notes` text NOT NULL DEFAULT '',
    MODIFY COLUMN `discount` float NOT NULL DEFAULT 0,
    MODIFY COLUMN `avatar_id` int NOT NULL DEFAULT 0,
    MODIFY COLUMN `last_att` datetime NOT NULL DEFAULT 0;
";

        $this->db->query($sql);
    }

    /**
     * @return void
     */
    private function invoicesItems(): void
    {
        $sql = "
ALTER TABLE invoices_items
    MODIFY COLUMN `name` varchar(255) NOT NULL DEFAULT '',
    MODIFY COLUMN `description` text NOT NULL DEFAULT '',
    MODIFY COLUMN `value` float NOT NULL DEFAULT 0,
    MODIFY COLUMN `plan_id` tinyint(4) NOT NULL DEFAULT 0;
";

        $this->db->query($sql);
    }
}