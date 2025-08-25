import { CartItem } from "@/hooks/use-cart";

export function generateWhatsAppMessage(items: CartItem[], totalAmount: number): string {
  let message = 'Halo!%20Saya%20ingin%20memesan:%0A%0A';
  
  items.forEach(item => {
    const itemTotal = item.price * item.quantity;
    message += `•%20${encodeURIComponent(item.name)}%20x${item.quantity}%20-%20Rp%20${itemTotal.toLocaleString('id-ID')}%0A`;
  });
  
  message += `%0ATotal:%20Rp%20${totalAmount.toLocaleString('id-ID')}%0A%0ATerima%20kasih!`;
  
  return message;
}

export function openWhatsApp(customMessage?: string): void {
  const message = customMessage || 'Halo!%20Saya%20ingin%20memesan%20bakpau';
  window.open(`https://wa.me/6285795573451?text=${message}`, '_blank');
}
