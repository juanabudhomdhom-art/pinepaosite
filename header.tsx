import { useState } from "react";
import { Link } from "wouter";
import { Menu, X, Shield } from "lucide-react";
import { Button } from "@/components/ui/button";
import { motion, AnimatePresence } from "framer-motion";

export default function Header() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  const scrollToSection = (sectionId: string) => {
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: "smooth" });
    }
    setMobileMenuOpen(false);
  };

  return (
    <header className="sticky top-0 z-50 bg-white shadow-md" data-testid="header-navigation">
      <div className="max-w-6xl mx-auto px-4 py-3">
        <div className="flex items-center justify-between">
          {/* Logo */}
          <Link href="/" className="flex items-center gap-2" data-testid="link-logo">
            <i className="fas fa-bread-slice text-2xl text-brand-orange"></i>
            <h1 className="text-xl font-bold text-brand-orange tracking-wider">Pinepao</h1>
          </Link>
          
          {/* Desktop Navigation */}
          <nav className="hidden md:flex items-center gap-6">
            <button 
              onClick={() => scrollToSection("menu")} 
              className="font-medium hover:text-brand-orange transition-colors"
              data-testid="button-menu-nav"
            >
              Menu
            </button>
            <button 
              onClick={() => scrollToSection("about")} 
              className="font-medium hover:text-brand-orange transition-colors"
              data-testid="button-about-nav"
            >
              Tentang
            </button>
            <button 
              onClick={() => scrollToSection("contact")} 
              className="font-medium hover:text-brand-orange transition-colors"
              data-testid="button-contact-nav"
            >
              Kontak
            </button>
            <Link href="/admin/login">
              <Button className="px-4 py-2 bg-brand-orange text-white rounded-lg hover:bg-brand-orange-dark transition-colors" data-testid="button-admin">
                <Shield className="mr-2 h-4 w-4" />
                Admin
              </Button>
            </Link>
          </nav>
          
          {/* Mobile Menu Toggle */}
          <Button
            variant="ghost"
            size="icon"
            className="md:hidden text-brand-orange text-xl"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            data-testid="button-mobile-menu"
          >
            {mobileMenuOpen ? <X /> : <Menu />}
          </Button>
        </div>
      </div>
      
      {/* Mobile Menu */}
      <AnimatePresence>
        {mobileMenuOpen && (
          <motion.div 
            className="md:hidden bg-white border-t" 
            data-testid="mobile-menu"
            initial={{ opacity: 0, height: 0 }}
            animate={{ opacity: 1, height: "auto" }}
            exit={{ opacity: 0, height: 0 }}
            transition={{ duration: 0.3, ease: "easeInOut" }}
          >
            <motion.div 
              className="px-4 py-2 space-y-2"
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              transition={{ delay: 0.1 }}
            >
            <button 
              onClick={() => scrollToSection("menu")}
              className="block w-full text-left py-2 font-medium hover:text-brand-orange transition-colors"
              data-testid="button-mobile-menu-nav"
            >
              Menu
            </button>
            <button 
              onClick={() => scrollToSection("about")}
              className="block w-full text-left py-2 font-medium hover:text-brand-orange transition-colors"
              data-testid="button-mobile-about-nav"
            >
              Tentang
            </button>
            <button 
              onClick={() => scrollToSection("contact")}
              className="block w-full text-left py-2 font-medium hover:text-brand-orange transition-colors"
              data-testid="button-mobile-contact-nav"
            >
              Kontak
            </button>
            <Link href="/admin/login">
              <button className="w-full text-left py-2 text-brand-orange font-medium" data-testid="button-mobile-admin">
                <Shield className="mr-2 h-4 w-4 inline" />
                Admin Login
              </button>
            </Link>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </header>
  );
}
