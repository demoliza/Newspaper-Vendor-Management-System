<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?>

ERROR - 2019-10-31 08:29:53 --> Severity: Warning  --> mysqli::query(): MySQL server has gone away C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 08:29:53 --> Severity: Warning  --> mysqli::query(): Error reading result set's header C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 08:29:53 --> Query error: MySQL server has gone away - Invalid query: INSERT INTO `default_collections` (`amount`, `c_type`, `cashier_id`, `date_added`, `date_added_x`, `supply_id`) VALUES ('2340','i','12','2019-10-31 08:29:51','2019-10-31','258553'), ('1755','i','12','2019-10-31 08:29:51','2019-10-31','258551'), ('1950','i','12','2019-10-31 08:29:51','2019-10-31','258549'), ('2795','i','12','2019-10-31 08:29:51','2019-10-31','258552'), ('2145','i','12','2019-10-31 08:29:51','2019-10-31','258550')
ERROR - 2019-10-31 08:29:53 --> Query error: MySQL server has gone away - Invalid query: UPDATE `default_supply` SET `paid` = CASE 
WHEN `id` = '258548' THEN '0'
WHEN `id` = '258553' THEN '2340'
WHEN `id` = '258551' THEN '1755'
WHEN `id` = '258549' THEN '1950'
WHEN `id` = '258552' THEN '2795'
WHEN `id` = '258550' THEN '2145'
ELSE `paid` END WHERE `id` IN('258548','258553','258551','258549','258552','258550')
ERROR - 2019-10-31 08:29:53 --> Query error: MySQL server has gone away - Invalid query: UPDATE `default_invoice` SET `approved` = 'yes', `approved_date` = '2019-10-31 07:29:53', `approved_by` = '12', `cleared_debts` = NULL WHERE `id` =  '42401'
ERROR - 2019-10-31 08:29:53 --> Query error: MySQL server has gone away - Invalid query: UPDATE `default_supply` SET `remitted_status` = 1 WHERE `id` IN ('258548', '258553', '258551', '258549', '258552', '258550') 
ERROR - 2019-10-31 09:08:58 --> Severity: Warning  --> mysqli::real_connect(): (HY000/2002): An attempt was made to access a socket in a way forbidden by its access permissions.
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 70
ERROR - 2019-10-31 09:08:59 --> Severity: Warning  --> mysqli::select_db(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 144
ERROR - 2019-10-31 09:08:59 --> Unable to select database: loffice
ERROR - 2019-10-31 09:08:59 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\cms\modules\users\models\ion_auth_model.php 86
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\DB_query_builder.php 1198
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::real_escape_string(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 301
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:00 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\loffice\system\codeigniter\core\Exceptions.php:183) C:\xampp\htdocs\loffice\system\codeigniter\core\Common.php 497
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 09:09:01 --> Severity: Notice  --> Trying to get property of non-object C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_result.php 49
ERROR - 2019-10-31 09:09:01 --> Severity: Warning  --> mysqli::query(): invalid object or resource mysqli
 C:\xampp\htdocs\loffice\system\codeigniter\database\drivers\mysqli\mysqli_driver.php 190
ERROR - 2019-10-31 10:59:31 --> Page Missing: apple-touch-icon.png
ERROR - 2019-10-31 11:57:26 --> Page Missing: apple-touch-icon.png
ERROR - 2019-10-31 13:43:14 --> Page Missing: apple-touch-icon.png
ERROR - 2019-10-31 14:24:13 --> Page Missing: apple-touch-icon.png
ERROR - 2019-10-31 14:49:53 --> Page Missing: apple-touch-icon.png
ERROR - 2019-10-31 15:42:23 --> Page Missing: apple-touch-icon.png
ERROR - 2019-10-31 16:58:29 --> Page Missing: apple-touch-icon.png
