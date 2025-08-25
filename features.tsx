import { Clock, Heart, Smartphone } from "lucide-react";

export default function Features() {
  const features = [
    {
      icon: <Clock className="text-2xl text-brand-orange" />,
      title: "Cepat & Fresh",
      description: "Bakpau dibuat fresh setiap hari dan diantar dalam kondisi hangat langsung ke tangan Anda."
    },
    {
      icon: <Heart className="text-2xl text-brand-orange" />,
      title: "Bahan Berkualitas",
      description: "Menggunakan bahan-bahan pilihan terbaik untuk menghasilkan bakpau berkualitas premium."
    },
    {
      icon: <Smartphone className="text-2xl text-brand-orange" />,
      title: "Pesan Mudah",
      description: "Interface yang user-friendly memudahkan Anda untuk memesan kapan saja, di mana saja."
    }
  ];

  return (
    <section className="py-16 bg-white" data-testid="features-section">
      <div className="max-w-6xl mx-auto px-4">
        <div className="text-center mb-12">
          <h3 className="text-3xl font-bold text-text-primary mb-4" data-testid="text-features-title">
            Mengapa Pilih PinePau?
          </h3>
          <p className="text-lg text-text-light max-w-2xl mx-auto" data-testid="text-features-subtitle">
            Kami berkomitmen memberikan pengalaman kuliner bakpau terbaik dengan layanan yang memuaskan.
          </p>
        </div>
        
        <div className="grid md:grid-cols-3 gap-8">
          {features.map((feature, index) => (
            <div key={index} className="text-center p-6 rounded-xl hover:shadow-lg transition-shadow" data-testid={`feature-item-${index}`}>
              <div className="w-16 h-16 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-4">
                {feature.icon}
              </div>
              <h4 className="text-xl font-semibold mb-2" data-testid={`text-feature-title-${index}`}>
                {feature.title}
              </h4>
              <p className="text-text-light" data-testid={`text-feature-description-${index}`}>
                {feature.description}
              </p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
