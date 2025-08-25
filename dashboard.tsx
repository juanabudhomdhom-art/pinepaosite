import { useState } from "react";
import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";
import { Link } from "wouter";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { useToast } from "@/hooks/use-toast";
import { apiRequest } from "@/lib/queryClient";
import { Product, InsertProduct, Order } from "@shared/schema";
import { Plus, Edit, Trash, BarChart, Package, ShoppingCart } from "lucide-react";

export default function AdminDashboard() {
  const [isAddProductOpen, setIsAddProductOpen] = useState(false);
  const [editingProduct, setEditingProduct] = useState<Product | null>(null);
  const { toast } = useToast();
  const queryClient = useQueryClient();

  // Queries
  const { data: products = [], isLoading: productsLoading } = useQuery<Product[]>({
    queryKey: ["/api/products"],
  });

  const { data: orders = [] } = useQuery<Order[]>({
    queryKey: ["/api/orders"],
  });

  const { data: stats } = useQuery({
    queryKey: ["/api/admin/stats"],
  });

  // Mutations
  const addProductMutation = useMutation({
    mutationFn: (product: InsertProduct) => apiRequest("POST", "/api/products", product),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["/api/products"] });
      queryClient.invalidateQueries({ queryKey: ["/api/admin/stats"] });
      toast({ title: "Produk berhasil ditambahkan" });
      setIsAddProductOpen(false);
    },
    onError: () => {
      toast({ title: "Gagal menambahkan produk", variant: "destructive" });
    },
  });

  const updateProductMutation = useMutation({
    mutationFn: ({ id, product }: { id: string; product: InsertProduct }) =>
      apiRequest("PUT", `/api/products/${id}`, product),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["/api/products"] });
      toast({ title: "Produk berhasil diperbarui" });
      setEditingProduct(null);
    },
    onError: () => {
      toast({ title: "Gagal memperbarui produk", variant: "destructive" });
    },
  });

  const deleteProductMutation = useMutation({
    mutationFn: (id: string) => apiRequest("DELETE", `/api/products/${id}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["/api/products"] });
      queryClient.invalidateQueries({ queryKey: ["/api/admin/stats"] });
      toast({ title: "Produk berhasil dihapus" });
    },
    onError: () => {
      toast({ title: "Gagal menghapus produk", variant: "destructive" });
    },
  });

  const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const form = e.currentTarget;
    const formData = new FormData(form);
    
    let imageUrl = editingProduct?.image || "";
    
    // Handle file upload if a file was selected
    const imageFile = formData.get("image") as File;
    if (imageFile && imageFile.size > 0) {
      try {
        const uploadFormData = new FormData();
        uploadFormData.append("image", imageFile);
        
        const uploadResponse = await fetch("/api/upload", {
          method: "POST",
          body: uploadFormData,
        });
        
        if (!uploadResponse.ok) {
          throw new Error("Failed to upload image");
        }
        
        const uploadResult = await uploadResponse.json();
        imageUrl = uploadResult.imageUrl;
      } catch (error) {
        toast({ 
          title: "Gagal mengunggah gambar", 
          description: "Silakan coba lagi",
          variant: "destructive" 
        });
        return;
      }
    }
    
    const product: InsertProduct = {
      name: formData.get("name") as string,
      description: formData.get("description") as string,
      price: parseInt(formData.get("price") as string),
      image: imageUrl,
      category: formData.get("category") as string,
      rating: 45, // Default 4.5 stars
      isActive: true,
    };

    if (editingProduct) {
      updateProductMutation.mutate({ id: editingProduct.id, product });
    } else {
      addProductMutation.mutate(product);
    }
  };

  const handleDelete = (id: string, name: string) => {
    if (window.confirm(`Hapus produk "${name}"?`)) {
      deleteProductMutation.mutate(id);
    }
  };

  const todayOrders = orders.filter(order => {
    const today = new Date().toDateString();
    const orderDate = new Date(order.createdAt).toDateString();
    return today === orderDate;
  });

  const totalRevenue = orders.reduce((sum, order) => sum + order.totalAmount, 0);

  return (
    <div className="min-h-screen bg-gray-50" data-testid="admin-dashboard">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 py-4">
          <div className="flex items-center justify-between">
            <div className="flex items-center gap-3">
              <i className="fas fa-user-shield text-brand-orange text-2xl"></i>
              <h1 className="text-2xl font-bold text-gray-900" data-testid="text-dashboard-title">
                Admin Dashboard
              </h1>
            </div>
            <Link href="/">
              <Button variant="outline" data-testid="button-back-to-website">
                Kembali ke Website
              </Button>
            </Link>
          </div>
        </div>
      </header>

      <main className="max-w-7xl mx-auto px-4 py-8">
        {/* Stats Cards */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <Card data-testid="card-total-products">
            <CardContent className="p-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-600">Total Produk</p>
                  <p className="text-3xl font-bold" data-testid="text-total-products">
                    {products.length}
                  </p>
                </div>
                <Package className="h-8 w-8 text-brand-orange" />
              </div>
            </CardContent>
          </Card>

          <Card data-testid="card-today-orders">
            <CardContent className="p-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-600">Pesanan Hari Ini</p>
                  <p className="text-3xl font-bold" data-testid="text-today-orders">
                    {todayOrders.length}
                  </p>
                </div>
                <ShoppingCart className="h-8 w-8 text-whatsapp" />
              </div>
            </CardContent>
          </Card>

          <Card data-testid="card-revenue">
            <CardContent className="p-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-600">Total Pendapatan</p>
                  <p className="text-3xl font-bold" data-testid="text-revenue">
                    Rp {totalRevenue.toLocaleString('id-ID')}
                  </p>
                </div>
                <BarChart className="h-8 w-8 text-yellow-500" />
              </div>
            </CardContent>
          </Card>
        </div>

        {/* Product Management */}
        <Card>
          <CardHeader>
            <div className="flex items-center justify-between">
              <CardTitle data-testid="text-product-management-title">Kelola Produk</CardTitle>
              <Dialog open={isAddProductOpen} onOpenChange={setIsAddProductOpen}>
                <DialogTrigger asChild>
                  <Button className="bg-brand-orange hover:bg-brand-orange-dark" data-testid="button-add-product">
                    <Plus className="mr-2 h-4 w-4" />
                    Tambah Produk
                  </Button>
                </DialogTrigger>
                <DialogContent data-testid="dialog-add-product">
                  <DialogHeader>
                    <DialogTitle>Tambah Produk Baru</DialogTitle>
                  </DialogHeader>
                  <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                      <Label htmlFor="name">Nama Produk</Label>
                      <Input
                        id="name"
                        name="name"
                        required
                        defaultValue={editingProduct?.name}
                        data-testid="input-product-name"
                      />
                    </div>
                    
                    <div>
                      <Label htmlFor="description">Deskripsi</Label>
                      <Textarea
                        id="description"
                        name="description"
                        required
                        defaultValue={editingProduct?.description}
                        data-testid="input-product-description"
                      />
                    </div>
                    
                    <div>
                      <Label htmlFor="price">Harga (Rp)</Label>
                      <Input
                        id="price"
                        name="price"
                        type="number"
                        required
                        defaultValue={editingProduct?.price}
                        data-testid="input-product-price"
                      />
                    </div>
                    
                    <div>
                      <Label htmlFor="image">Gambar Produk (JPG)</Label>
                      <Input
                        id="image"
                        name="image"
                        type="file"
                        accept=".jpg,.jpeg,.png,.gif"
                        required={!editingProduct}
                        data-testid="input-product-image"
                      />
                      {editingProduct && (
                        <p className="text-sm text-gray-500 mt-1">
                          Kosongkan jika tidak ingin mengubah gambar
                        </p>
                      )}
                    </div>
                    
                    <div>
                      <Label htmlFor="category">Kategori</Label>
                      <Select name="category" defaultValue={editingProduct?.category || "classic"}>
                        <SelectTrigger data-testid="select-product-category">
                          <SelectValue placeholder="Pilih kategori" />
                        </SelectTrigger>
                        <SelectContent>
                          <SelectItem value="classic">Classic</SelectItem>
                          <SelectItem value="premium">Premium</SelectItem>
                          <SelectItem value="savory">Gurih</SelectItem>
                          <SelectItem value="healthy">Sehat</SelectItem>
                        </SelectContent>
                      </Select>
                    </div>
                    
                    <Button 
                      type="submit" 
                      className="w-full bg-brand-orange hover:bg-brand-orange-dark"
                      disabled={addProductMutation.isPending || updateProductMutation.isPending}
                      data-testid="button-submit-product"
                    >
                      {editingProduct ? "Perbarui Produk" : "Tambah Produk"}
                    </Button>
                  </form>
                </DialogContent>
              </Dialog>
            </div>
          </CardHeader>
          
          <CardContent>
            {productsLoading ? (
              <div className="space-y-4">
                {[...Array(3)].map((_, i) => (
                  <div key={i} className="skeleton h-16 w-full"></div>
                ))}
              </div>
            ) : (
              <Table data-testid="table-products">
                <TableHeader>
                  <TableRow>
                    <TableHead>Gambar</TableHead>
                    <TableHead>Nama</TableHead>
                    <TableHead>Deskripsi</TableHead>
                    <TableHead>Harga</TableHead>
                    <TableHead>Kategori</TableHead>
                    <TableHead>Aksi</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {products.map((product) => (
                    <TableRow key={product.id} data-testid={`row-product-${product.id}`}>
                      <TableCell>
                        <img
                          src={product.image}
                          alt={product.name}
                          className="w-16 h-12 object-cover rounded"
                          data-testid={`img-product-table-${product.id}`}
                        />
                      </TableCell>
                      <TableCell className="font-medium" data-testid={`text-product-table-name-${product.id}`}>
                        {product.name}
                      </TableCell>
                      <TableCell className="max-w-xs truncate" data-testid={`text-product-table-description-${product.id}`}>
                        {product.description}
                      </TableCell>
                      <TableCell data-testid={`text-product-table-price-${product.id}`}>
                        Rp {product.price.toLocaleString('id-ID')}
                      </TableCell>
                      <TableCell data-testid={`text-product-table-category-${product.id}`}>
                        {product.category}
                      </TableCell>
                      <TableCell>
                        <div className="flex gap-2">
                          <Button
                            size="sm"
                            variant="outline"
                            onClick={() => {
                              setEditingProduct(product);
                              setIsAddProductOpen(true);
                            }}
                            data-testid={`button-edit-${product.id}`}
                          >
                            <Edit className="h-4 w-4" />
                          </Button>
                          <Button
                            size="sm"
                            variant="outline"
                            className="text-red-600 hover:text-red-700"
                            onClick={() => handleDelete(product.id, product.name)}
                            data-testid={`button-delete-${product.id}`}
                          >
                            <Trash className="h-4 w-4" />
                          </Button>
                        </div>
                      </TableCell>
                    </TableRow>
                  ))}
                </TableBody>
              </Table>
            )}
          </CardContent>
        </Card>
      </main>
    </div>
  );
}
