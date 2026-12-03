<?php
declare(strict_types=1);
$root=dirname(__DIR__); $checks=[];
$checks['Единая точка входа']=is_file($root.'/public/index.php');
$checks['Router']=is_file($root.'/src/Core/Router.php');
$checks['HomeController']=is_file($root.'/src/Controllers/HomeController.php');
$checks['CatalogController']=is_file($root.'/src/Controllers/CatalogController.php');
$checks['404 view']=is_file($root.'/views/404.php');
$checks['Dataset routes']=is_file($root.'/dataset/routes.csv');
$checks['Dataset pages']=is_file($root.'/dataset/pages.json');
$checks['Каталог использует тестовые 3 товара']=substr_count(file_get_contents($root.'/src/Controllers/CatalogController.php'), "'id' =>")===3;
$checks['Нет преждевременной корзины']=!is_file($root.'/src/Services/CartService.php');
foreach($checks as $label=>$ok) echo ($ok?'[OK] ':'[FAIL] ').$label.PHP_EOL;
exit(in_array(false,$checks,true)?1:0);
