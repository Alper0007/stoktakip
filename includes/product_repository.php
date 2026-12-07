<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
function read_products(): array {
    if (!file_exists(PRODUCTS_FILE)) return [];
    $data=json_decode(file_get_contents(PRODUCTS_FILE),true);
    if (!is_array($data)) throw new RuntimeException('products.json okunamadı veya bozuk.');
    return $data;
}
function write_products(array $products): void {
    if (!is_dir(DATA_DIR)) mkdir(DATA_DIR,0775,true);
    file_put_contents(PRODUCTS_FILE,json_encode(array_values($products),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX);
}
function get_products(): array { return read_products(); }
function find_product(string $id): ?array {
    foreach (read_products() as $p) if ($p['id']===$id) return $p;
    return null;
}
function add_product(array $v): void {
    $now=date('Y-m-d H:i:s');
    $products=read_products();
    $products[]=['id'=>bin2hex(random_bytes(8)),'name'=>trim($v['name']),'category'=>trim($v['category']),'price'=>(float)$v['price'],'stock'=>(int)$v['stock'],'critical_stock'=>(int)$v['critical_stock'],'status'=>$v['status'],'created_at'=>$now,'updated_at'=>$now];
    write_products($products);
}
function update_product(string $id,array $v): bool {
    $products=read_products();
    foreach ($products as $i=>$p) if ($p['id']===$id) {
        $products[$i]=array_merge($p,['name'=>trim($v['name']),'category'=>trim($v['category']),'price'=>(float)$v['price'],'stock'=>(int)$v['stock'],'critical_stock'=>(int)$v['critical_stock'],'status'=>$v['status'],'updated_at'=>date('Y-m-d H:i:s')]);
        write_products($products); return true;
    }
    return false;
}
function delete_product(string $id): bool {
    $products=read_products();
    $new=array_values(array_filter($products,fn($p)=>$p['id']!==$id));
    if (count($new)===count($products)) return false;
    write_products($new); return true;
}
