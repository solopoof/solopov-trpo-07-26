<?php
declare(strict_types=1);
namespace App\Controllers;
final class CatalogController extends BaseController {
    public function index(): void {
        $items = [
            ['id' => 1, 'name' => 'Настольная игра «Путешествие»', 'price' => 1290],
            ['id' => 2, 'name' => 'Карточная игра «Экспедиция»', 'price' => 790],
            ['id' => 3, 'name' => 'Пазл «Старый город»', 'price' => 590],
        ];
        $this->render('catalog', ['title' => 'Каталог', 'items' => $items]);
    }
}
