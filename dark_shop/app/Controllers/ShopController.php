<?php
class ShopController extends Controller {
    private ProductModel  $products;
    private CategoryModel $categories;

    public function __construct() {
        $this->products   = new ProductModel();
        $this->categories = new CategoryModel();
    }

    public function index(array $p): void {
        $featured   = $this->products->getFeatured(8);
        $categories = $this->categories->getAllWithCount();
        $recent     = $this->products->getFeatured(4);
        $siteName   = SettingModel::get('site_name', APP_NAME);
        $this->render('shop/index', compact('featured', 'categories', 'recent', 'siteName'), 'layouts/base');
    }

    public function shop(array $p): void {
        $q          = $this->input('q', '');
        $categoryId = $this->input('category') ? (int)$this->input('category') : null;
        $sort       = $this->input('sort', 'newest');
        $page       = max(1, (int)$this->input('page', 1));
        $result     = $this->products->search($q, $categoryId, $sort, $page);
        $categories = $this->categories->getAllWithCount();
        $this->render('shop/shop', compact('result', 'categories', 'q', 'categoryId', 'sort', 'page'), 'layouts/base');
    }

    public function search(array $p): void {
        $this->shop($p);
    }

    public function product(array $params): void {
        $product = $this->products->getBySlug($params['slug']);
        if (!$product) $this->abort(404);
        $reviews  = $this->products->getReviews($product['id']);
        $tags     = $this->products->getTags($product['id']);
        $related  = DB::query('
            SELECT * FROM products WHERE category_id = ? AND id != ? AND status = "active" LIMIT 4
        ', [$product['category_id'], $product['id']]);
        $userReview = null;
        if (Auth::check()) {
            $userReview = DB::queryOne('SELECT * FROM product_reviews WHERE product_id = ? AND user_id = ?',
                [$product['id'], Auth::id()]);
        }
        $this->render('shop/product', compact('product', 'reviews', 'tags', 'related', 'userReview'), 'layouts/base');
    }

    public function submitReview(array $params): void {
        $product = $this->products->getBySlug($params['slug']);
        if (!$product) $this->abort(404);
        $rating = (int)$this->input('rating');
        $review = $this->input('review');

        if (!$rating) {
            Flash::set('error', 'Please select a star rating.');
        } elseif (!$review) {
            Flash::set('error', 'Please write a review comment.');
        } elseif ($rating < 1 || $rating > 5) {
            Flash::set('error', 'Invalid rating provided.');
        } else {
            $this->products->addReview($product['id'], Auth::id(), $rating, $review);
            Flash::set('success', 'Thank you! Your review has been submitted.');
        }
        $this->redirect('/product/' . $product['slug']);
    }

    public function download(array $p): void {
        $token = $_GET['token'] ?? '';
        $result = FileHandler::validateDownloadToken($token);
        if (!$result) {
            Flash::set('error', 'Download link expired or invalid.');
            $this->redirect('/dashboard/downloads');
        }
        [$orderItemId, $userId] = $result;
        if (Auth::id() !== $userId) $this->abort(403);

        $item = DB::queryOne('
            SELECT oi.*, p.file_path, p.title, p.download_limit, d.id as dl_id, d.download_count, d.expires_at
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            LEFT JOIN downloads d ON d.order_item_id = oi.id
            WHERE oi.id = ?
        ', [$orderItemId]);

        if (!$item) $this->abort(404);
        // Check expiry
        if ($item['expires_at'] && strtotime($item['expires_at']) < time()) {
            Flash::set('error', 'Download has expired.');
            $this->redirect('/dashboard/downloads');
        }
        // Check limit
        if ($item['download_limit'] && $item['download_count'] >= $item['download_limit']) {
            Flash::set('error', 'Download limit reached.');
            $this->redirect('/dashboard/downloads');
        }
        // Check order is paid
        $order = DB::queryOne('SELECT * FROM orders WHERE id = (SELECT order_id FROM order_items WHERE id = ?)', [$orderItemId]);
        if (!$order || $order['status'] !== 'completed') {
            Flash::set('error', 'Order not yet confirmed.');
            $this->redirect('/dashboard/orders');
        }

        DB::execute('UPDATE downloads SET download_count = download_count + 1, last_downloaded_at = NOW() WHERE id = ?', [$item['dl_id']]);
        FileHandler::streamDownload(UPLOAD_PATH . $item['file_path'], $item['title'] . '.' . pathinfo($item['file_path'], PATHINFO_EXTENSION));
    }
}
