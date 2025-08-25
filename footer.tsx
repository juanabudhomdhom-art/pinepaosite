import { Link } from "wouter";

export default function Footer() {
  const scrollToSection = (sectionId: string) => {
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <footer className="bg-gray-800 text-white py-12" data-testid="footer">
      <div className="max-w-6xl mx-auto px-4">
        <div className="grid md:grid-cols-3 gap-8">
          {/* Company Info */}
          <div>
            <div className="flex items-center gap-2 mb-4">
              <i className="fas fa-bread-slice text-2xl text-brand-orange"></i>
              <h4 className="text-xl font-bold">PinePao</h4>
            </div>
            <p className="text-gray-400 mb-4">
              Menghadirkan kelezatan bakpao tradisional dengan sentuhan modern untuk kepuasan kuliner Anda.
            </p>
            <div className="flex gap-4">
              <a href="#" className="text-gray-400 hover:text-brand-orange transition-colors" data-testid="link-facebook">
                <i className="fab fa-facebook text-xl"></i>
              </a>
              <a href="#" className="text-gray-400 hover:text-brand-orange transition-colors" data-testid="link-instagram">
                <i className="fab fa-instagram text-xl"></i>
              </a>
              <a href="#" className="text-gray-400 hover:text-brand-orange transition-colors" data-testid="link-twitter">
                <i className="fab fa-twitter text-xl"></i>
              </a>
              <a href="https://wa.me/6285795573451" className="text-gray-400 hover:text-brand-orange transition-colors" data-testid="link-whatsapp">
                <i className="fab fa-whatsapp text-xl"></i>
              </a>
            </div>
          </div>
          
          {/* Quick Links */}
          <div>
            <h5 className="font-semibold text-lg mb-4">Menu Cepat</h5>
            <ul className="space-y-2 text-gray-400">
              <li>
                <button onClick={() => scrollToSection("menu")} className="hover:text-brand-orange transition-colors" data-testid="button-footer-menu">
                  Menu Bakpao
                </button>
              </li>
              <li>
                <button onClick={() => scrollToSection("about")} className="hover:text-brand-orange transition-colors" data-testid="button-footer-about">
                  Tentang Kami
                </button>
              </li>
              <li>
                <a href="#" className="hover:text-brand-orange transition-colors" data-testid="link-how-to-order">
                  Cara Pesan
                </a>
              </li>
              <li>
                <a href="#" className="hover:text-brand-orange transition-colors" data-testid="link-faq">
                  FAQ
                </a>
              </li>
            </ul>
          </div>
          
          {/* Contact */}
          <div>
            <h5 className="font-semibold text-lg mb-4">Kontak</h5>
            <ul className="space-y-2 text-gray-400">
              <li className="flex items-center gap-2">
                <i className="fas fa-phone text-brand-orange"></i>
                <span data-testid="text-phone">+62 857-9557-3451</span>
              </li>
              <li className="flex items-center gap-2">
                <i className="fas fa-envelope text-brand-orange"></i>
                <span data-testid="text-email">info@pinepao.com</span>
              </li>
              <li className="flex items-center gap-2">
                <i className="fas fa-clock text-brand-orange"></i>
                <span data-testid="text-hours">08:00 - 22:00 WIB</span>
              </li>
            </ul>
          </div>
        </div>
        
        <div className="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
          <p>&copy; 2024 PinePao. Semua hak cipta dilindungi.</p>
        </div>
      </div>
    </footer>
  );
}
