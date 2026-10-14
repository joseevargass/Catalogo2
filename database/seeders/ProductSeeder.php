<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Auriculares Inalámbricos Nova ANC Elite',
                'category' => 'Tecnología',
                'price' => 189.99,
                'description' => 'Cancelación activa de ruido híbrida de nivel profesional, audio espacial 360° y hasta 40 horas de batería continua.',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                'stock' => 24,
                'is_featured' => true,
            ],
            [
                'name' => 'Smartwatch Nova Apex Pro',
                'category' => 'Tecnología',
                'price' => 249.50,
                'description' => 'Pantalla AMOLED curva de 1.43 pulgadas, monitorización avanzada de salud, GPS de doble banda y caja de titanio aeroespacial.',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
                'stock' => 18,
                'is_featured' => true,
            ],
            [
                'name' => 'Teclado Mecánico Nova Tactile Studio',
                'category' => 'Tecnología',
                'price' => 129.00,
                'description' => 'Interruptores ópticos intercambiables en caliente, chasis de aluminio pulido anodizado e iluminación RGB personalizable por tecla.',
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80',
                'stock' => 35,
                'is_featured' => false,
            ],
            [
                'name' => 'Altavoz Portátil Nova SoundSphere',
                'category' => 'Tecnología',
                'price' => 99.95,
                'description' => 'Sonido inmersivo de 360 grados, resistencia al agua IPX7 y batería de 24 horas perfecta para interiores y exteriores.',
                'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=800&q=80',
                'stock' => 40,
                'is_featured' => false,
            ],
            [
                'name' => 'Gafas de Sol Polarizadas Aviator Horizon',
                'category' => 'Accesorios',
                'price' => 85.00,
                'description' => 'Montura ultraligera de acetato japonés con lentes polarizadas de protección UV400 y tratamiento antirreflejante.',
                'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=800&q=80',
                'stock' => 28,
                'is_featured' => true,
            ],
            [
                'name' => 'Mochila Modular Urbana Nova Nomad',
                'category' => 'Accesorios',
                'price' => 119.00,
                'description' => 'Compartimento acolchado para portátil de 16", tejido reciclado Cordura impermeable y puerto de carga magnético integrado.',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                'stock' => 15,
                'is_featured' => true,
            ],
            [
                'name' => 'Billetera Minimalista MagSafe Cuero Nórdico',
                'category' => 'Accesorios',
                'price' => 45.00,
                'description' => 'Cuero de grano entero curtido vegetal con bloqueo RFID integrado y capacidad para hasta 8 tarjetas.',
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=800&q=80',
                'stock' => 50,
                'is_featured' => false,
            ],
            [
                'name' => 'Cinturón Reversible Cuero Italiano Artesanal',
                'category' => 'Accesorios',
                'price' => 59.90,
                'description' => 'Diseño reversible de doble cara negro/coñac con hebilla de acero inoxidable mate y acabado pulido a mano.',
                'image' => 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?auto=format&fit=crop&w=800&q=80',
                'stock' => 22,
                'is_featured' => false,
            ],
            [
                'name' => 'Lámpara Escultural de Mesa Lumina Minimal',
                'category' => 'Hogar',
                'price' => 135.00,
                'description' => 'Estructura de cerámica artesanal mate con difusor de luz cálida regulable mediante control táctil de 3 niveles.',
                'image' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80',
                'stock' => 12,
                'is_featured' => true,
            ],
            [
                'name' => 'Difusor Ultrasónico de Aromaterapia Mist Pure',
                'category' => 'Hogar',
                'price' => 49.90,
                'description' => 'Difusión en frío con tecnología ultrasónica silenciosa, temporizador inteligente y luz ambiental cálida efecto vela.',
                'image' => 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=800&q=80',
                'stock' => 30,
                'is_featured' => false,
            ],
            [
                'name' => 'Cafetera de Goteo Manual Artesanal Pour-Over',
                'category' => 'Hogar',
                'price' => 68.00,
                'description' => 'Vidrio borosilicato de alta resistencia térmica con cuello de madera de nogal y filtro permanente de acero microperforado.',
                'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80',
                'stock' => 16,
                'is_featured' => false,
            ],
            [
                'name' => 'Set de Tazas Cerámica Wabi-Sabi (4 piezas)',
                'category' => 'Hogar',
                'price' => 42.50,
                'description' => 'Modeladas a mano con esmaltado reactivo en tonos tierra y piedra volcánica. Apta para microondas y lavavajillas.',
                'image' => 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?auto=format&fit=crop&w=800&q=80',
                'stock' => 25,
                'is_featured' => false,
            ],
            [
                'name' => 'Botella Térmica Inox Vacuum 750ml',
                'category' => 'Estilo de vida',
                'price' => 34.90,
                'description' => 'Acero inoxidable 18/8 de triple capa que mantiene bebidas frías 24h o calientes 12h sin condensación externa.',
                'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80',
                'stock' => 45,
                'is_featured' => true,
            ],
            [
                'name' => 'Esterilla de Yoga Ecológica de Corcho Natural',
                'category' => 'Estilo de vida',
                'price' => 72.00,
                'description' => 'Base de caucho natural antideslizante con superficie superior de corcho orgánico sostenible y guías de alineación grabadas con láser.',
                'image' => 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?auto=format&fit=crop&w=800&q=80',
                'stock' => 20,
                'is_featured' => false,
            ],
            [
                'name' => 'Cuaderno de Notas en Piel Reutilizable Nova Journal',
                'category' => 'Estilo de vida',
                'price' => 38.00,
                'description' => 'Papel de piedra impermeable de 120 gsm, encuadernación en piel genuina y soporte elástico para pluma estilográfica.',
                'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800&q=80',
                'stock' => 33,
                'is_featured' => false,
            ],
            [
                'name' => 'Vela Aromática de Cera de Soja & Cedro Ahumado',
                'category' => 'Estilo de vida',
                'price' => 28.50,
                'description' => 'Cera vegetal 100% natural vertida a mano en vaso de vidrio ahumado con mecha de madera crujiente y aceites botánicos puros.',
                'image' => 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=800&q=80',
                'stock' => 60,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['name' => $productData['name']],
                $productData
            );
        }
    }
}
