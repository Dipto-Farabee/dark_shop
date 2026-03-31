<?php
class AdminProductController extends Controller {
    private ProductModel  $products;
    private CategoryModel $categories;

    public function __construct() {
        $this->products   = new ProductModel();
        $this->categories = new CategoryModel();
    }

    public function index(array $p): void {
        $page     = max(1, (int)($p['page'] ?? $this->input('page', 1)));
        $search   = $this->input('q', '');
        $where    = $search ? 'title LIKE ?' : '';
        $params   = $search ? ["%{$search}%"] : [];
        $result   = $this->products->paginate($page, 20, $where, $params);
        $this->renderAdmin('products/index', compact('result', 'search'));
    }

    public function create(array $p): void {
        $categories = $this->categories->all('name', 'ASC');
        $tags       = DB::query('SELECT * FROM tags ORDER BY name');
        $this->renderAdmin('products/form', compact('categories', 'tags'));
    }

    public function store(array $p): void {
        $data = $this->getFormData();
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $fileName = FileHandler::uploadProduct($_FILES['file']);
            if (!$fileName) { Flash::set('error', 'File upload failed.'); $this->redirect('/admin/products/create'); }
            $data['file_path'] = $fileName;
        }
        if (isset($_FILES['preview_image']) && $_FILES['preview_image']['error'] === UPLOAD_ERR_OK) {
            $imgName = FileHandler::uploadImage($_FILES['preview_image']);
            if ($imgName) $data['preview_image'] = $imgName;
        }
        $tagIds = isset($_POST['tags']) ? array_map('intval', $_POST['tags']) : [];
        $this->products->createWithTags($data, $tagIds);
        Flash::set('success', 'Product created successfully.');
        $this->redirect('/admin/products');
    }

    public function edit(array $params): void {
        $product    = $this->products->find((int)$params['id']);
        if (!$product) $this->abort(404);
        $categories = $this->categories->all('name', 'ASC');
        $tags       = DB::query('SELECT * FROM tags ORDER BY name');
        $productTags= array_column($this->products->getTags($product['id']), 'id');
        $this->renderAdmin('products/form', compact('product', 'categories', 'tags', 'productTags'));
    }

    public function update(array $params): void {
        $id   = (int)$params['id'];
        $data = $this->getFormData();
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $fileName = FileHandler::uploadProduct($_FILES['file']);
            if ($fileName) {
                $old = $this->products->find($id);
                if ($old && $old['file_path']) FileHandler::deleteFile($old['file_path']);
                $data['file_path'] = $fileName;
            }
        }
        if (isset($_FILES['preview_image']) && $_FILES['preview_image']['error'] === UPLOAD_ERR_OK) {
            $imgName = FileHandler::uploadImage($_FILES['preview_image']);
            if ($imgName) $data['preview_image'] = $imgName;
        }
        $tagIds = isset($_POST['tags']) ? array_map('intval', $_POST['tags']) : [];
        $this->products->updateWithTags($id, $data, $tagIds);
        Flash::set('success', 'Product updated.');
        $this->redirect('/admin/products');
    }

    public function delete(array $params): void {
        $product = $this->products->find((int)$params['id']);
        if ($product && $product['file_path']) FileHandler::deleteFile($product['file_path']);
        $this->products->delete((int)$params['id']);
        Flash::set('success', 'Product deleted.');
        $this->redirect('/admin/products');
    }

    private function getFormData(): array {
        return [
            'title'          => $this->input('title'),
            'description'    => $this->input('description'),
            'category_id'    => (int)$this->input('category_id'),
            'price'          => (float)$this->input('price'),
            'sale_price'     => $this->input('sale_price') ? (float)$this->input('sale_price') : null,
            'type'           => $this->input('type', 'file'),
            'download_limit' => $this->input('download_limit') ? (int)$this->input('download_limit') : null,
            'expiry_days'    => $this->input('expiry_days') ? (int)$this->input('expiry_days') : null,
            'status'         => $this->input('status', 'active'),
        ];
    }
}
