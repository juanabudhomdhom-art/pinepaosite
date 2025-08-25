import Header from "@/components/layout/header";
import Footer from "@/components/layout/footer";
import Hero from "@/components/sections/hero";
import Features from "@/components/sections/features";
import Menu from "@/components/sections/menu";
import About from "@/components/sections/about";
import FloatingCart from "@/components/cart/floating-cart";
import CartPanel from "@/components/cart/cart-panel";
import Notification from "@/components/ui/notification";

export default function Home() {
  return (
    <div className="min-h-screen bg-gray-50">
      <Header />
      <main>
        <Hero />
        <Features />
        <Menu />
        <About />
      </main>
      <Footer />
      <FloatingCart />
      <CartPanel />
      <Notification />
    </div>
  );
}
