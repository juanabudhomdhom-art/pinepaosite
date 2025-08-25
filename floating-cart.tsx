import { ShoppingCart } from "lucide-react";
import { Button } from "@/components/ui/button";
import { useCart } from "@/hooks/use-cart";

export default function FloatingCart() {
  const { items, toggleCart } = useCart();
  const totalItems = items.reduce((sum, item) => sum + item.quantity, 0);

  return (
    <Button
      onClick={toggleCart}
      className="fixed bottom-6 right-6 w-14 h-14 bg-whatsapp text-white rounded-full shadow-lg hover:bg-whatsapp-dark transition-all transform hover:scale-110 flex items-center justify-center z-50 floating-cart"
      data-testid="button-floating-cart"
    >
      <ShoppingCart className="text-lg" />
      {totalItems > 0 && (
        <span 
          className="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold"
          data-testid="text-cart-badge"
        >
          {totalItems}
        </span>
      )}
    </Button>
  );
}
