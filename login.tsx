import { useState } from "react";
import { useLocation } from "wouter";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Alert, AlertDescription } from "@/components/ui/alert";
import { useToast } from "@/hooks/use-toast";
import { apiRequest } from "@/lib/queryClient";

export default function AdminLogin() {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState("");
  const [, setLocation] = useLocation();
  const { toast } = useToast();

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    setError("");

    try {
      await apiRequest("POST", "/api/admin/login", {
        username,
        password,
      });

      toast({
        title: "Login berhasil",
        description: "Selamat datang di dashboard admin",
      });

      setLocation("/admin/dashboard");
    } catch (error: any) {
      setError(error.message || "Login gagal");
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-brand-orange to-brand-orange-dark flex items-center justify-center p-4" data-testid="admin-login-page">
      <Card className="w-full max-w-md shadow-xl">
        <CardHeader className="text-center">
          <CardTitle className="text-2xl font-bold text-brand-orange mb-2" data-testid="text-login-title">
            Login Admin PinePau
          </CardTitle>
          <div className="flex items-center justify-center gap-2 mb-4">
            <i className="fas fa-bread-slice text-2xl text-brand-orange"></i>
            <span className="text-lg font-semibold text-brand-orange">PinePau</span>
          </div>
        </CardHeader>
        
        <CardContent>
          {error && (
            <Alert variant="destructive" className="mb-4" data-testid="error-message">
              <AlertDescription>{error}</AlertDescription>
            </Alert>
          )}
          
          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="space-y-2">
              <Label htmlFor="username">Username</Label>
              <Input
                id="username"
                type="text"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                required
                className="w-full"
                data-testid="input-username"
              />
            </div>
            
            <div className="space-y-2">
              <Label htmlFor="password">Password</Label>
              <Input
                id="password"
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                required
                className="w-full"
                data-testid="input-password"
              />
            </div>
            
            <Button
              type="submit"
              className="w-full bg-brand-orange hover:bg-brand-orange-dark"
              disabled={isLoading}
              data-testid="button-login"
            >
              {isLoading ? "Masuk..." : "Masuk"}
            </Button>
          </form>
          
          <div className="text-center mt-4">
            <Button 
              variant="link" 
              onClick={() => setLocation("/")}
              className="text-brand-orange"
              data-testid="button-back-to-website"
            >
              Kembali ke Website
            </Button>
          </div>
        </CardContent>
      </Card>
    </div>
  );
}
