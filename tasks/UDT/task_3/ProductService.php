<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Services\Logger;

class ProductService
{
    private ProductRepository $productRepository;
    private Logger $logger;

    public function __construct(ProductRepository $productRepository, Logger $logger)
    {
        $this->productRepository = $productRepository;
        $this->logger = $logger;
    }

    public function getAllProducts(): array
    {
        $this->logger->info('ProductService: Getting all products');
        
        try {
            $products = $this->productRepository->getAllProducts();
            $this->logger->info('ProductService: Successfully retrieved products', [
                'count' => count($products)
            ]);
            
            return $products;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Failed to get products', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getProductById(int $id): ?array
    {
        $this->logger->info('ProductService: Getting product by ID', ['id' => $id]);
        
        try {
            $product = $this->productRepository->getProductById($id);
            
            if ($product) {
                $this->logger->info('ProductService: Product found', ['id' => $id]);
            } else {
                $this->logger->warning('ProductService: Product not found', ['id' => $id]);
            }
            
            return $product;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Failed to get product by ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function searchProducts(string $searchTerm): array
    {
        $this->logger->info('ProductService: Searching products', ['search_term' => $searchTerm]);
        
        try {
            $products = $this->productRepository->getProductsByName($searchTerm);
            
            $this->logger->info('ProductService: Search completed', [
                'search_term' => $searchTerm,
                'results_count' => count($products)
            ]);
            
            return $products;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Search failed', [
                'search_term' => $searchTerm,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createProduct(array $productData): int
    {
        $this->logger->info('ProductService: Creating new product', $productData);
        
        $this->validateProductData($productData);
        
        try {
            $productId = $this->productRepository->createProduct($productData);
            
            $this->logger->info('ProductService: Product created successfully', [
                'product_id' => $productId,
                'product_data' => $productData
            ]);
            
            return $productId;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Failed to create product', [
                'product_data' => $productData,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function updateProduct(int $id, array $productData): bool
    {
        $this->logger->info('ProductService: Updating product', array_merge(['id' => $id], $productData));
        
        $this->validateProductData($productData);
        
        try {
            $success = $this->productRepository->updateProduct($id, $productData);
            
            if ($success) {
                $this->logger->info('ProductService: Product updated successfully', ['id' => $id]);
            } else {
                $this->logger->warning('ProductService: Product update failed', ['id' => $id]);
            }
            
            return $success;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Failed to update product', [
                'id' => $id,
                'product_data' => $productData,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deleteProduct(int $id): bool
    {
        $this->logger->info('ProductService: Deleting product', ['id' => $id]);
        
        try {
            $success = $this->productRepository->deleteProduct($id);
            
            if ($success) {
                $this->logger->info('ProductService: Product deleted successfully', ['id' => $id]);
            } else {
                $this->logger->warning('ProductService: Product deletion failed', ['id' => $id]);
            }
            
            return $success;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Failed to delete product', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getProductStatistics(): array
    {
        $this->logger->info('ProductService: Getting product statistics');
        
        try {
            $totalProducts = $this->productRepository->getProductCount();
            $allProducts = $this->productRepository->getAllProducts();
            
            $totalValue = array_sum(array_column($allProducts, 'price'));
            $totalQuantity = array_sum(array_column($allProducts, 'quantity'));
            
            $statistics = [
                'total_products' => $totalProducts,
                'total_value' => $totalValue,
                'total_quantity' => $totalQuantity,
                'average_price' => $totalProducts > 0 ? round($totalValue / $totalProducts, 2) : 0
            ];
            
            $this->logger->info('ProductService: Statistics calculated', $statistics);
            
            return $statistics;
            
        } catch (\Exception $e) {
            $this->logger->error('ProductService: Failed to get statistics', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    private function validateProductData(array $data): void
    {
        $requiredFields = ['name', 'art', 'price', 'quantity'];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field])) {
                throw new \InvalidArgumentException("Missing required field: {$field}");
            }
        }
        
        if (!is_numeric($data['price']) || $data['price'] < 0) {
            throw new \InvalidArgumentException("Price must be a positive number");
        }
        
        if (!is_numeric($data['quantity']) || $data['quantity'] < 0) {
            throw new \InvalidArgumentException("Quantity must be a positive number");
        }
        
        if (empty(trim($data['name']))) {
            throw new \InvalidArgumentException("Product name cannot be empty");
        }
        
        if (empty(trim($data['art']))) {
            throw new \InvalidArgumentException("Product art cannot be empty");
        }
    }
}
