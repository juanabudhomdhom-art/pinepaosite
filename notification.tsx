import { useState, useEffect } from "react";
import { CheckCircle } from "lucide-react";

interface NotificationProps {
  message?: string;
  isVisible?: boolean;
}

let showNotificationGlobally: (message: string) => void = () => {};

export function showNotification(message: string) {
  showNotificationGlobally(message);
}

export default function Notification({ message: propMessage, isVisible: propIsVisible }: NotificationProps = {}) {
  const [message, setMessage] = useState(propMessage || "");
  const [isVisible, setIsVisible] = useState(propIsVisible || false);

  useEffect(() => {
    showNotificationGlobally = (msg: string) => {
      setMessage(msg);
      setIsVisible(true);
      setTimeout(() => {
        setIsVisible(false);
      }, 3000);
    };
  }, []);

  if (!isVisible || !message) return null;

  return (
    <div 
      className={`fixed top-6 right-6 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform z-50 ${
        isVisible ? 'translate-x-0' : 'translate-x-full'
      }`}
      data-testid="notification"
    >
      <div className="flex items-center gap-2">
        <CheckCircle className="w-5 h-5" />
        <span data-testid="notification-text">{message}</span>
      </div>
    </div>
  );
}
