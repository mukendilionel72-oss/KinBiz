<?php
// app/Console/Commands/MakeServiceCommand.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MakeServiceCommand extends Command
{
    protected $signature = 'make:service {name} {--force : Overwrite existing file}';

    protected $description = 'Create a new service class';

    public function handle()
    {
        $name = $this->argument('name');
        $serviceName = $this->generateServiceName(ucfirst($name));
        $servicesDirectory = app_path("Services");

        // Create services directory if it doesn't exist
        if (!File::isDirectory($servicesDirectory)) {
            File::makeDirectory($servicesDirectory, 0755, true);
            $this->info('Services directory created.');
        }

        $servicePath = app_path("Services/{$serviceName}.php");

        // Check if file exists and force option
        if (File::exists($servicePath) && !$this->option('force')) {
            $this->error("Service {$serviceName} already exists!");
            $this->info('Use --force to overwrite.');
            return;
        }

        // Generate and save the service
        File::put($servicePath, $this->generateServiceStub($serviceName));
        
        $this->info("Service {$serviceName} created successfully!");
        $this->line("Location: {$servicePath}");
    }

    protected function generateServiceName($name)
    {
        if (Str::endsWith($name, 'Service')) {
            return $name;
        }

        return $name . 'Service';
    }

    protected function generateServiceStub($name)
    {
        // Map des services prédéfinis avec leurs stubs
        $predefinedServices = [
            'CartService' => 'generateCartServiceStub',
            'CompareService' => 'generateCompareServiceStub',
            'WishlistService' => 'generateWishlistServiceStub',
            'WishService' => 'generateWishlistServiceStub',
            'StripeService' => 'generateStripeServiceStub',
            'PaypalService' => 'generatePaypalServiceStub',
        ];

        // Utilise le stub prédéfini si disponible, sinon stub par défaut
        if (array_key_exists($name, $predefinedServices)) {
            $method = $predefinedServices[$name];
            return $this->$method($name);
        }

        return $this->generateDefaultServiceStub($name);
    }

    protected function generateDefaultServiceStub($name)
    {
        return <<<EOT
<?php

namespace App\Services;

class {$name}
{
    /**
     * Create a new service instance.
     */
    public function __construct()
    {
        // Initialization code here
    }

    // Add your service methods here
}
EOT;
    }

    protected function generateCartServiceStub($name)
    {
        return <<<EOT
<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class {$name}
{
    /**
     * Add a product to cart or update quantity if already present
     */
    public function addToCart(\$productId, \$quantity)
    {
        \$cart = Session::get('cart', []);

        if (isset(\$cart[\$productId])) {
            \$cart[\$productId] += \$quantity;
        } else {
            \$cart[\$productId] = \$quantity;
        }

        Session::put('cart', \$cart);
    }
    
    /**
     * Remove a product from cart or reduce quantity
     */
    public function removeFromCart(\$productId, \$quantity)
    {
        \$cart = Session::get('cart', []);

        if (isset(\$cart[\$productId])) {
            if (\$cart[\$productId] <= \$quantity) {
                unset(\$cart[\$productId]);
            } else {
                \$cart[\$productId] -= \$quantity;
            }

            Session::put('cart', \$cart);
        }
    }

    /**
     * Clear the entire cart
     */
    public function clearCart()
    {
        Session::forget('cart');
    }

    /**
     * Get complete cart details with product information
     */
    public function getCartDetails()
    {
        \$cart = Session::get('cart', []);
        \$result = [
            'items' => [],
            'sub_total' => 0,
            'cart_count' => 0,
        ];

        foreach (\$cart as \$productId => \$quantity) {
            \$product = Product::find(\$productId);
            
            if (\$product) {
                \$subTotal = \$product->soldePrice * \$quantity;
                
                \$result['items'][] = [
                    'product' => [
                        'id' => \$product->id,
                        'name' => \$product->name,
                        'soldePrice' => \$product->soldePrice,
                        'regularPrice' => \$product->regularPrice,
                        'imageUrls' => \$product->imageUrls(),
                    ],
                    'quantity' => \$quantity,
                    'sub_total' => \$subTotal,
                ];
                
                \$result['sub_total'] += \$subTotal;
                \$result['cart_count'] += \$quantity;
            }
        }

        return \$result;
    }
}
EOT;
    }

    protected function generateCompareServiceStub($name)
    {
        return <<<EOT
<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class {$name}
{
    /**
     * Add a product to comparison list
     */
    public function addToCompare(\$productId)
    {
        \$compare = Session::get('compare', []);
        
        // Limit to 4 products and avoid duplicates
        if (!in_array(\$productId, \$compare) && count(\$compare) < 4) {
            \$compare[] = \$productId;
            Session::put('compare', \$compare);
        }
        
        return \$this->getCompareCount();
    }

    /**
     * Remove a product from comparison list
     */
    public function removeFromCompare(\$productId)
    {
        \$compare = Session::get('compare', []);
        \$compare = array_diff(\$compare, [\$productId]);
        Session::put('compare', array_values(\$compare));
        
        return \$this->getCompareCount();
    }

    /**
     * Clear all products from comparison
     */
    public function clearCompare()
    {
        Session::forget('compare');
        return 0;
    }

    /**
     * Get number of products in comparison
     */
    public function getCompareCount()
    {
        return count(Session::get('compare', []));
    }

    /**
     * Get detailed comparison products
     */
    public function getCompareDetails()
    {
        \$compareIds = Session::get('compare', []);
        \$products = Product::whereIn('id', \$compareIds)->get();
        
        return [
            'items' => \$products,
            'compare_count' => count(\$compareIds)
        ];
    }
}
EOT;
    }

    protected function generateWishlistServiceStub($name)
    {
        return <<<EOT
<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class {$name}
{
    /**
     * Add a product to wishlist
     */
    public function addToWishlist(\$productId)
    {
        \$wishlist = Session::get('wishlist', []);
        
        if (!in_array(\$productId, \$wishlist)) {
            \$wishlist[] = \$productId;
            Session::put('wishlist', \$wishlist);
        }
        
        return \$this->getWishlistCount();
    }

    /**
     * Remove a product from wishlist
     */
    public function removeFromWishlist(\$productId)
    {
        \$wishlist = Session::get('wishlist', []);
        \$wishlist = array_diff(\$wishlist, [\$productId]);
        Session::put('wishlist', array_values(\$wishlist));
        
        return \$this->getWishlistCount();
    }

    /**
     * Clear all products from wishlist
     */
    public function clearWishlist()
    {
        Session::forget('wishlist');
        return 0;
    }

    /**
     * Get number of products in wishlist
     */
    public function getWishlistCount()
    {
        return count(Session::get('wishlist', []));
    }

    /**
     * Get detailed wishlist products
     */
    public function getWishlistDetails()
    {
        \$wishlistIds = Session::get('wishlist', []);
        \$products = Product::whereIn('id', \$wishlistIds)->get();
        
        return [
            'items' => \$products,
            'wishlist_count' => count(\$wishlistIds)
        ];
    }

    /**
     * Check if product is in wishlist
     */
    public function isInWishlist(\$productId)
    {
        \$wishlist = Session::get('wishlist', []);
        return in_array(\$productId, \$wishlist);
    }
}
EOT;
    }

    protected function generateStripeServiceStub($name)
    {
        return <<<EOT
<?php

namespace App\Services;

use App\Models\Method;
use Illuminate\Support\Facades\App;

class {$name}
{
    private \$method;

    public function __construct()
    {
        \$this->method = Method::where('name', 'Stripe')->first();
    }

    /**
     * Get Stripe public key based on environment
     */
    public function getPublicKey()
    {
        if (\$this->method) {
            return App::environment('production')
                ? \$this->method->prod_public_key
                : \$this->method->test_public_key;
        }

        return null;
    }

    /**
     * Get Stripe private key based on environment
     */
    public function getPrivateKey()
    {
        if (\$this->method) {
            return App::environment('production')
                ? \$this->method->prod_private_key
                : \$this->method->test_private_key;
        }

        return null;
    }
}
EOT;
    }

    protected function generatePaypalServiceStub($name)
    {
        return <<<EOT
<?php

namespace App\Services;

use App\Models\Method;
use Illuminate\Support\Facades\App;

class {$name}
{
    private \$method;

    public function __construct()
    {
        \$this->method = Method::where('name', 'Paypal')->first();
    }

    /**
     * Get PayPal public key based on environment
     */
    public function getPublicKey()
    {
        if (\$this->method) {
            return App::environment('production')
                ? \$this->method->prod_public_key
                : \$this->method->test_public_key;
        }

        return null;
    }

    /**
     * Get PayPal private key based on environment
     */
    public function getPrivateKey()
    {
        if (\$this->method) {
            return App::environment('production')
                ? \$this->method->prod_private_key
                : \$this->method->test_private_key;
        }

        return null;
    }
}
EOT;
    }
}