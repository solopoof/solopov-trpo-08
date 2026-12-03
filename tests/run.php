<?php
declare(strict_types=1);
require dirname(__DIR__).'/bootstrap.php';
use App\Repositories\ProductRepository;
$root=dirname(__DIR__); $checks=[];
$checks['Товары читаются из JSON']=count((new ProductRepository($root.'/dataset/products.json',$root.'/dataset/categories.json'))->all())>0;
$checks['Категории читаются из JSON']=count((new ProductRepository($root.'/dataset/products.json',$root.'/dataset/categories.json'))->categories())>0;
$checks['Модель Product']=is_file($root.'/src/Models/Product.php');
$checks['Модель Category']=is_file($root.'/src/Models/Category.php');
$checks['ProductRepository']=is_file($root.'/src/Repositories/ProductRepository.php');
$checks['Каталог не открывает JSON во view']=!str_contains(file_get_contents($root.'/views/catalog.php'),'file_get_contents');
$checks['Нет преждевременной корзины']=!is_file($root.'/src/Services/CartService.php');
foreach($checks as $label=>$ok) echo ($ok?'[OK] ':'[FAIL] ').$label.PHP_EOL;
exit(in_array(false,$checks,true)?1:0);
