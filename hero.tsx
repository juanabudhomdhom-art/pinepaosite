import { Button } from "@/components/ui/button";
import { openWhatsApp } from "@/lib/whatsapp";
import { motion } from "framer-motion";

export default function Hero() {
  const scrollToMenu = () => {
    const element = document.getElementById("menu");
    if (element) {
      element.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <section className="relative bg-gradient-to-br from-brand-orange to-brand-orange-dark text-white" data-testid="hero-section">
      {/* Background overlay */}
      <div className="absolute inset-0 bg-black/50"></div>
      <div 
        className="absolute inset-0 bg-cover bg-center" 
        style={{
          backgroundImage: "url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&h=1080')"
        }}
      ></div>
      
      <div className="relative z-10 max-w-6xl mx-auto px-4 py-20 text-center">
        <motion.h2 
          className="text-4xl md:text-5xl font-bold mb-6" 
          data-testid="text-hero-title"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.2 }}
        >
          Bakpau Lezat <br />Langsung Antar
        </motion.h2>
        <motion.p 
          className="text-lg md:text-xl mb-8 max-w-2xl mx-auto opacity-90" 
          data-testid="text-hero-subtitle"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.4 }}
        >
          Nikmati kelezatan bakpau tradisional dengan cita rasa modern. Pesan sekarang dan rasakan kehangatan di setiap gigitan.
        </motion.p>
        
        <motion.div 
          className="flex flex-col sm:flex-row gap-4 justify-center"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.6 }}
        >
          <motion.div
            whileHover={{ scale: 1.05 }}
            whileTap={{ scale: 0.95 }}
          >
            <Button 
              onClick={scrollToMenu}
              className="px-8 py-3 bg-white text-brand-orange font-semibold rounded-full hover:bg-gray-100 transition-all"
              data-testid="button-view-menu"
            >
              <i className="fas fa-utensils mr-2"></i>
              Lihat Menu
            </Button>
          </motion.div>
          
          <motion.div
            whileHover={{ scale: 1.05 }}
            whileTap={{ scale: 0.95 }}
          >
            <Button 
              onClick={() => openWhatsApp()}
              className="px-8 py-3 bg-whatsapp text-white font-semibold rounded-full hover:bg-whatsapp-dark transition-all"
              data-testid="button-order-now"
            >
              <i className="fab fa-whatsapp mr-2"></i>
              Pesan Sekarang
            </Button>
          </motion.div>
        </motion.div>
      </div>
    </section>
  );
}
