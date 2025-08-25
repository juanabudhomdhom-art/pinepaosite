import { X, Trash, Plus, Minus } from "lucide-react";
import { Button } from "@/components/ui/button";
import { useCart } from "@/hooks/use-cart";
import { generateWhatsAppMessage } from "@/lib/whatsapp";

export default function CartPanel() {
  const { items, isOpen, toggleCart, updateQuantity, clearCart, totalAmount } = useCart();

  if (!isOpen) return null;

  const handleCheckout = () => {
    if (items.length === 0) return;
    
    const message = generateWhatsAppMessage(items, totalAmount);
    window.open(`https://wa.me/6285795573451?text=${message}`, '_blank');
  };

  return (
    <div className="fixed inset-0 z-50" data-testid="cart-panel">
      <div className="absolute inset-0 bg-black/50" onClick={toggleCart}></div>
      <div className="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl max-h-[80vh] flex flex-col">
        {/* Cart Header */}
        <div className="flex items-center justify-between p-6 border-b">
          <h3 className="text-xl font-semibold" data-testid="text-cart-title">Keranjang Belanja</h3>
          <Button 
            variant="ghost" 
            size="icon"
            onClick={toggleCart}
            className="text-gray-400 hover:text-gray-600"
            data-testid="button-close-cart"
          >
            <X className="text-xl" />
          </Button>
        </div>
        
        {/* Cart Items */}
        <div className="flex-1 overflow-y-auto p-6" data-testid="cart-items-container">
          {items.length === 0 ? (
            <div className="text-center text-gray-500 py-8" data-testid="empty-cart">
              <i className="fas fa-shopping-cart text-4xl mb-4"></i>
              <p>Keranjang kosong</p>
              <p className="text-sm">Tambahkan produk untuk memulai pesanan</p>
            </div>
          ) : (
            <div className="space-y-4">
              {items.map((item) => (
                <div key={item.id} className="flex items-center gap-4 py-3 border-b last:border-b-0" data-testid={`cart-item-${item.id}`}>
                  <img 
                    src={item.image} 
                    alt={item.name}
                    className="w-16 h-16 object-cover rounded-lg"
                    data-testid={`img-cart-item-${item.id}`}
                  />
                  <div className="flex-1">
                    <h4 className="font-medium" data-testid={`text-cart-item-name-${item.id}`}>
                      {item.name}
                    </h4>
                    <p className="text-sm text-gray-500" data-testid={`text-cart-item-price-${item.id}`}>
                      Rp {item.price.toLocaleString('id-ID')}
                    </p>
                  </div>
                  <div className="flex items-center gap-3">
                    <Button
                      size="sm"
                      variant="outline"
                      className="w-8 h-8 rounded-full p-0"
                      onClick={() => updateQuantity(item.id, item.quantity - 1)}
                      data-testid={`button-decrease-${item.id}`}
                    >
                      <Minus className="text-xs" />
                    </Button>
                    <span className="font-medium w-8 text-center" data-testid={`text-quantity-${item.id}`}>
                      {item.quantity}
                    </span>
                    <Button
                      size="sm"
                      variant="outline"
                      className="w-8 h-8 rounded-full p-0"
                      onClick={() => updateQuantity(item.id, item.quantity + 1)}
                      data-testid={`button-increase-${item.id}`}
                    >
                      <Plus className="text-xs" />
                    </Button>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
        
        {/* Cart Footer */}
        {items.length > 0 && (
          <div className="border-t p-6">
            <div className="flex items-center justify-between mb-4">
              <span className="text-lg font-semibold">Total:</span>
              <span className="text-xl font-bold text-brand-orange" data-testid="text-cart-total">
                Rp {totalAmount.toLocaleString('id-ID')}
              </span>
            </div>
            
            <div className="flex gap-3">
              <Button
                onClick={clearCart}
                variant="outline"
                className="flex-1 py-3"
                data-testid="button-clear-cart"
              >
                <Trash className="mr-2 h-4 w-4" />
                Kosongkan
              </Button>
              <Button
                onClick={handleCheckout}
                className="flex-2 bg-whatsapp text-white py-3 px-6 hover:bg-whatsapp-dark flex items-center justify-center gap-2"
                data-testid="button-checkout"
              >
                <i className="fab fa-whatsapp"></i>
                Pesan via WhatsApp
              </Button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
