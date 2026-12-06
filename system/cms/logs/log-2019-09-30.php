<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?>

ERROR - 2019-09-30 12:03:43 --> Page Missing: apple-touch-icon.png
ERROR - 2019-09-30 12:03:46 --> Page Missing: apple-touch-icon.png
ERROR - 2019-09-30 12:03:47 --> Page Missing: apple-touch-icon.png
ERROR - 2019-09-30 18:46:19 --> Severity: Warning  --> mysqli::query(): (70100/1317): Query execution was interrupted C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-09-30 18:46:19 --> Query error: Query execution was interrupted - Invalid query: SELECT `default_collections`.*, `default_collections`.`id` AS `id`, `default_agent`.`id` AS `aid`, `default_agent`.`name`, `default_agent`.`agent_code`, `default_supply`.`ed_id`, `default_editions`.`vol_no`, `default_editions`.`edition_no`, `default_product`.`short_title`
FROM `default_collections`
JOIN `default_supply` ON `default_supply`.`id` = `default_collections`.`supply_id`
JOIN `default_editions` ON `default_editions`.`id` = `default_supply`.`ed_id`
JOIN `default_product` ON `default_product`.`id` = `default_editions`.`product_id`
JOIN `default_agent` ON `default_agent`.`id` = `default_supply`.`ag_id`
JOIN `default_agent_zones` ON `default_agent_zones`.`id` = `default_agent`.`zone_id`
WHERE `agent_type` =  'booking'
ORDER BY `date_added` DESC, `ag_id` DESC, `short_title` DESC, `vol_no` DESC
 LIMIT 100
ERROR - 2019-09-30 20:03:36 --> Page Missing: apple-touch-icon.png
