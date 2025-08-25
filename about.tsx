import { MapPin, Phone, Mail } from "lucide-react";

export default function About() {
  return (
    <section id="about" className="py-16 bg-gray-50" data-testid="about-section">
      <div className="max-w-6xl mx-auto px-4">
        <div className="grid md:grid-cols-2 gap-12 items-center">
          {/* About Content */}
          <div>
            <h3 className="text-3xl font-bold text-text-primary mb-6" data-testid="text-about-title">
              Tentang PinePau
            </h3>
            <p className="text-text-light mb-4 leading-relaxed" data-testid="text-about-description-1">
              PinePau lahir dari kecintaan terhadap kuliner tradisional Indonesia, khususnya bakpau. 
              Kami berkomitmen untuk menyajikan bakpau berkualitas tinggi dengan cita rasa autentik 
              namun tetap mengikuti tren kuliner modern.
            </p>
            <p className="text-text-light mb-6 leading-relaxed" data-testid="text-about-description-2">
              Setiap bakpau dibuat dengan resep turun-temurun yang telah disempurnakan, 
              menggunakan bahan-bahan pilihan terbaik untuk memberikan pengalaman kuliner yang tak terlupakan.
            </p>
            
            {/* Contact Info */}
            <div className="space-y-4" id="contact">
              <div className="flex items-center gap-3" data-testid="contact-address">
                <MapPin className="text-brand-orange text-lg" />
                <span>Jl. Bakpau Lezat No. 123, Jakarta</span>
              </div>
              <div className="flex items-center gap-3" data-testid="contact-phone">
                <Phone className="text-brand-orange text-lg" />
                <span>+62 857-9557-3451</span>
              </div>
              <div className="flex items-center gap-3" data-testid="contact-email">
                <Mail className="text-brand-orange text-lg" />
                <span>info@pinepau.com</span>
              </div>
            </div>
          </div>
          
          {/* About Image */}
          <div className="relative">
            <img 
              src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&h=600"
              alt="Modern bakery interior with steaming equipment"
              className="rounded-2xl shadow-xl w-full"
              data-testid="img-about-bakery"
            />
            <div className="absolute inset-0 bg-gradient-to-t from-brand-orange/20 to-transparent rounded-2xl"></div>
          </div>
        </div>
      </div>
    </section>
  );
}
