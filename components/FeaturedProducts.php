<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-2 fw-bold" style="color: #2b4968; font-family: 'Playfair Display', Georgia, serif; font-size: 2.6rem;">Featured Products</h2>
            <p class="text-muted mx-auto mb-0" style="font-size: 1.05rem; color: #64748b;">
                Premium picks curated exclusively for you.
            </p>
        </div>

        <div class="row g-4">
            <?php
            $featuredIds = [5, 3, 16, 29];
            $placeholders = implode(',', array_fill(0, count($featuredIds), '?'));
            $stmt = $pdo->prepare("SELECT id, name, price, discount_price, stock, image FROM products WHERE id IN ($placeholders) ORDER BY FIELD(id, $placeholders)");
            $stmt->execute(array_merge($featuredIds, $featuredIds));
            $featuredItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($featuredItems)) {
                $featuredItems = $pdo->query("SELECT id, name, price, discount_price, stock, image FROM products WHERE stock > 0 ORDER BY id ASC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
            }

            foreach ($featuredItems as $item):
                $displayPrice = (!empty($item['discount_price']) && $item['discount_price'] > 0) ? $item['discount_price'] : $item['price'];
                $productLink = 'product-details.php?id=' . (int)$item['id'];
            ?>
            <div class="col-md-3">
                <div class="card h-100 border-0 featured-product-card p-3">
                    <div style="background-color: #ffffff; aspect-ratio: 1 / 1; border-radius: 8px; overflow: hidden;">
                        <a href="<?= htmlspecialchars($productLink) ?>" class="d-block w-100 h-100 text-decoration-none">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                        </a>
                    </div>
                    <div class="card-body text-center pt-3 pb-0 px-0 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title text-truncate mb-1" style="font-family: 'Playfair Display', serif; color: #2c3e50; font-weight: 600;">
                                <a href="<?= htmlspecialchars($productLink) ?>" class="text-decoration-none" style="color: inherit;"><?= htmlspecialchars($item['name']) ?></a>
                            </h5>
                            <p class="card-text text-theme fw-bold mb-3" style="font-size: 1.15rem;">₹<?= formatIndianNumber($displayPrice) ?></p>
                        </div>
                        <?php if ((int)$item['stock'] > 0): ?>
                        <form action="cart.php" method="POST" class="w-100">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-outline-theme w-100 rounded-pill shadow-sm" style="font-size: 0.85rem; letter-spacing: 1px;">Add to Cart</button>
                        </form>
                        <?php else: ?>
                        <button type="button" class="btn btn-outline-secondary w-100 rounded-pill" style="font-size: 0.85rem; letter-spacing: 1px;" disabled>Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
