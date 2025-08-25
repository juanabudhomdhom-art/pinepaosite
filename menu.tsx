import { useState } from "react";
import { useQuery } from "@tanstack/react-query";
import { Button } from "@/components/ui/button";
import { useCart } from "@/hooks/use-cart";
import { Product } from "@shared/schema";
import { Star } from "lucide-react";
import { motion } from "framer-motion";

export default function Menu() {
  const [activeCategory, setActiveCategory] = useState("all");
  const { addToCart } = useCart();

  const { data: products = [], isLoading } = useQuery<Product[]>({
    queryKey: ["/api/products"],
  });

  const categories = [
    { id: "all", name: "Semua" },
    { id: "classic", name: "Classic" },
    { id: "premium", name: "Premium" },
    { id: "savory", name: "Gurih" },
    { id: "healthy", name: "Sehat" },
  ];

  const filteredProducts = activeCategory === "all" 
    ? products 
    : products.filter(product => product.category === activeCategory);

  const handleAddToCart = (product: Product) => {
    addToCart({
      id: product.id,
      name: product.name,
      price: product.price,
      image: product.image,
      quantity: 1
    });
  };

  if (isLoading) {
    return (
      <section className="py-16 bg-gray-50" data-testid="menu-section">
        <div className="max-w-6xl mx-auto px-4">
          <div className="text-center mb-12">
            <div className="skeleton h-8 w-64 mx-auto mb-4"></div>
            <div className="skeleton h-4 w-96 mx-auto"></div>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {[...Array(6)].map((_, i) => (
              <div key={i} className="bg-white rounded-xl shadow-md p-4">
                <div className="skeleton h-48 w-full mb-4 rounded-xl"></div>
                <div className="skeleton h-6 w-3/4 mb-2"></div>
                <div className="skeleton h-4 w-full mb-4"></div>
                <div className="skeleton h-10 w-full"></div>
              </div>
            ))}
          </div>
        </div>
      </section>
    );
  }

  return (
    <section id="menu" className="py-16 bg-gray-50" data-testid="menu-section">
      <div className="max-w-6xl mx-auto px-4">
        <div className="text-center mb-12">
          <h3 className="text-3xl font-bold text-text-primary mb-4" data-testid="text-menu-title">
            Menu Bakpau Kami
          </h3>
          <p className="text-lg text-text-light" data-testid="text-menu-subtitle">
            Pilihan varian bakpau lezat dengan berbagai rasa yang menggugah selera
          </p>
        </div>
        
        {/* Category Filter */}
        <div className="flex flex-wrap justify-center gap-3 mb-8" data-testid="category-filter">
          {categories.map((category) => (
            <motion.div key={category.id} whileHover={{ scale: 1.05 }} whileTap={{ scale: 0.95 }}>
              <Button
                onClick={() => setActiveCategory(category.id)}
                className={`px-4 py-2 rounded-full font-medium transition-all category-filter ${
                  activeCategory === category.id
                    ? "bg-brand-orange text-white"
                    : "bg-white text-text-primary border border-gray-200 hover:bg-brand-orange hover:text-white"
                }`}
                data-testid={`button-filter-${category.id}`}
              >
                {category.name}
              </Button>
            </motion.div>
          ))}
        </div>
        
        {/* Products Grid */}
        <motion.div 
          className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
          initial="hidden"
          animate="visible"
          variants={{
            hidden: { opacity: 0 },
            visible: {
              opacity: 1,
              transition: {
                staggerChildren: 0.1
              }
            }
          }}
        >
          {filteredProducts.map((product, index) => (
            <motion.div 
              key={product.id}
              className="product-card bg-white rounded-xl shadow-md hover:shadow-lg transition-all"
              data-testid={`card-product-${product.id}`}
              variants={{
                hidden: { opacity: 0, y: 50 },
                visible: { opacity: 1, y: 0 }
              }}
              whileHover={{ y: -10, transition: { duration: 0.2 } }}
              transition={{ duration: 0.5, delay: index * 0.1 }}
            >
              <div className="relative overflow-hidden rounded-t-xl">
                <img 
                  src={product.image}
                  alt={product.name}
                  className="w-full h-48 object-cover transition-transform hover:scale-105"
                  data-testid={`img-product-${product.id}`}
                />
                <div className="absolute top-3 left-3">
                  <span className={`px-2 py-1 text-white text-xs font-medium rounded-full ${
                    product.category === "classic" ? "bg-brand-orange" :
                    product.category === "premium" ? "bg-yellow-500" :
                    product.category === "savory" ? "bg-green-500" :
                    product.category === "healthy" ? "bg-blue-500" :
                    "bg-brand-orange"
                  }`}>
                    {categories.find(cat => cat.id === product.category)?.name || "Classic"}
                  </span>
                </div>
              </div>
              
              <div className="p-5">
                <h4 className="text-xl font-semibold mb-2" data-testid={`text-product-name-${product.id}`}>
                  {product.name}
                </h4>
                <p className="text-text-light mb-3 text-sm" data-testid={`text-product-description-${product.id}`}>
                  {product.description}
                </p>
                
                <div className="flex items-center justify-between mb-4">
                  <span className="text-xl font-bold text-brand-orange" data-testid={`text-product-price-${product.id}`}>
                    Rp {product.price.toLocaleString('id-ID')}
                  </span>
                  <div className="flex items-center text-yellow-400">
                    <Star className="w-4 h-4 fill-current" />
                    <span className="ml-1 text-sm text-text-light" data-testid={`text-product-rating-${product.id}`}>
                      {(product.rating / 10).toFixed(1)}
                    </span>
                  </div>
                </div>
                
                <motion.div
                  whileHover={{ scale: 1.02 }}
                  whileTap={{ scale: 0.98 }}
                >
                  <Button 
                    onClick={() => handleAddToCart(product)}
                    className="w-full bg-whatsapp text-white py-3 rounded-lg font-medium hover:bg-whatsapp-dark transition-colors flex items-center justify-center gap-2"
                    data-testid={`button-add-to-cart-${product.id}`}
                  >
                  <i className="fas fa-shopping-cart"></i>
                  Tambah ke Keranjang
                  </Button>
                </motion.div>
              </div>
            </motion.div>
          ))}
        </motion.div>

        {filteredProducts.length === 0 && !isLoading && (
          <div className="text-center py-8" data-testid="empty-products">
            <p className="text-text-light">Tidak ada produk dalam kategori ini.</p>
          </div>
        )}
      </div>
    </section>
  );
}
