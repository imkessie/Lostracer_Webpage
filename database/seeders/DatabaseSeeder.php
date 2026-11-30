<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accountsByEmail = $this->seedAccounts();
        $categoryMap = $this->seedCategories();
        $this->seedPosts($accountsByEmail, $categoryMap);
    }

    /**
     * Seed 37 experimental accounts: 30 users, 5 security, and 2 IT admins.
     *
     * @return array<string, User>
     */
    private function seedAccounts(): array
    {
        $passwordHash = Hash::make('password');
        $verifiedAt = now();

        $accountSpecs = [
            // 30 Campus Users (@student.uph.edu)
            ['Kevin Wijaya', 'kevin.wijaya@student.uph.edu', 'user'],
            ['Clarissa Tanoto', 'clarissa.tanoto@student.uph.edu', 'user'],
            ['Daniel Hutapea', 'daniel.hutapea@student.uph.edu', 'user'],
            ['Jessica Tanuwijaya', 'jessica.tanuwijaya@student.uph.edu', 'user'],
            ['Joshua Santoso', 'joshua.santoso@student.uph.edu', 'user'],
            ['Michelle Gunawan', 'michelle.gunawan@student.uph.edu', 'user'],
            ['Matthew Kusuma', 'matthew.kusuma@student.uph.edu', 'user'],
            ['Felicia Setiawan', 'felicia.setiawan@student.uph.edu', 'user'],
            ['Timothy Tampubolon', 'timothy.tampubolon@student.uph.edu', 'user'],
            ['Natasha Limanto', 'natasha.limanto@student.uph.edu', 'user'],
            ['Jonathan Hartono', 'jonathan.hartono@student.uph.edu', 'user'],
            ['Evelyn Susanto', 'evelyn.susanto@student.uph.edu', 'user'],
            ['Samuel Sitompul', 'samuel.sitompul@student.uph.edu', 'user'],
            ['Vanessa Lesmana', 'vanessa.lesmana@student.uph.edu', 'user'],
            ['Christopher Pranoto', 'christopher.pranoto@student.uph.edu', 'user'],
            ['Grace Simanjuntak', 'grace.simanjuntak@student.uph.edu', 'user'],
            ['Nicholas Widjaja', 'nicholas.widjaja@student.uph.edu', 'user'],
            ['Stephanie Kurniawan', 'stephanie.kurniawan@student.uph.edu', 'user'],
            ['Andreas Budiman', 'andreas.budiman@student.uph.edu', 'user'],
            ['Rachel Lengkong', 'rachel.lengkong@student.uph.edu', 'user'],
            ['Bryan Tjandra', 'bryan.tjandra@student.uph.edu', 'user'],
            ['Gabriella Panggabean', 'gabriella.panggabean@student.uph.edu', 'user'],
            ['Christian Nugroho', 'christian.nugroho@student.uph.edu', 'user'],
            ['Audrey Darmawan', 'audrey.darmawan@student.uph.edu', 'user'],
            ['Michael Suryadi', 'michael.suryadi@student.uph.edu', 'user'],
            ['Valerie Sihombing', 'valerie.sihombing@student.uph.edu', 'user'],
            ['Kenneth Chandra', 'kenneth.chandra@student.uph.edu', 'user'],
            ['Kezia Sondakh', 'kezia.sondakh@student.uph.edu', 'user'],
            ['Made Mahendra', 'made.mahendra@student.uph.edu', 'user'],
            ['Celine Pramono', 'celine.pramono@student.uph.edu', 'user'],

            // 5 Security Officers (@uph.edu)
            ['Petrus Manullang', 'petrus.manullang@uph.edu', 'security'],
            ['Hendro Wibowo', 'hendro.wibowo@uph.edu', 'security'],
            ['Yohanes Sutanto', 'yohanes.sutanto@uph.edu', 'security'],
            ['Bambang Prasetyo', 'bambang.prasetyo@uph.edu', 'security'],
            ['Antonius Situmorang', 'antonius.situmorang@uph.edu', 'security'],

            // 2 IT Admins (@uph.edu)
            ['Albertus Hartawan', 'albertus.hartawan@uph.edu', 'it_admin'],
            ['Monica Wijayanti', 'monica.wijayanti@uph.edu', 'it_admin'],
        ];

        $accountsByEmail = [];
        foreach ($accountSpecs as [$name, $email, $role]) {
            $accountsByEmail[$email] = User::create([
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'is_blocked' => false,
                'email_verified_at' => $verifiedAt,
                'password' => $passwordHash,
            ]);
        }

        return $accountsByEmail;
    }

    /**
     * Ensure standard item categories exist.
     *
     * @return array<string, int>
     */
    private function seedCategories(): array
    {
        $categories = [
            'Electronics & Gadgets',
            'Identity Cards (KTM/KTP/SIM)',
            'Personal Accessories',
            'Clothing & Apparel',
            'Books & Stationery',
            'Others',
        ];

        $categoryMap = [];
        foreach ($categories as $categoryName) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            $categoryMap[$categoryName] = $category->id;
        }

        return $categoryMap;
    }

    /**
     * Seed 13 varied realistic posts (8 found, 5 lost) with real photos across all categories and buildings.
     *
     * @param  array<string, User>  $accountsByEmail
     * @param  array<string, int>  $categoryMap
     */
    private function seedPosts(array $accountsByEmail, array $categoryMap): void
    {
        $shelfMoveMonths = (int) config('lostracer.retention.shelf_move_months', 3);
        $expirationMonths = (int) config('lostracer.retention.expiration_months', 6);

        $postSpecs = [
            [
                'author' => 'clarissa.tanoto@student.uph.edu',
                'category' => 'Electronics & Gadgets',
                'type' => 'found',
                'title' => 'Anker PowerCore 10000mAh Matte Black + Braided Cable',
                'description' => 'Found plugged into the wall outlet beside the study booth near the east stairs. A short grey braided USB-C cable was still attached. Turned in to the Building B security desk right after afternoon class.',
                'building' => 'Building B',
                'floor_detail' => 'Floor 4, Outside Room B408',
                'days_ago' => 1,
                'hours_ago' => 3,
                'custody_location' => 'Pos Keamanan Gedung B',
                'deposit_note' => 'Handed to Officer Hendro Wibowo (Afternoon Shift, 15:40).',
                'hidden_detail' => 'Tiny silver initials scratched near the serial label and four blue LED indicator dots.',
                'is_sensitive' => false,
                'photo_file' => 'found-01-powerbank.jpg',
                'tags' => ['powerbank', 'anker', 'charger', 'electronics'],
            ],
            [
                'author' => 'petrus.manullang@uph.edu',
                'category' => 'Identity Cards (KTM/KTP/SIM)',
                'type' => 'found',
                'title' => 'UPH Student ID Card (KTM) in Navy Lanyard',
                'description' => 'Turned in by a student who found the card holder near the ground-floor printing kiosk. Identity details are hidden from public view for privacy; the owner can claim with proof of enrollment.',
                'building' => 'Building A',
                'floor_detail' => 'Floor 1, Near Printing Area',
                'days_ago' => 2,
                'hours_ago' => 2,
                'custody_location' => 'Gudang Lost & Found — Lemari Terkunci (Barang Bernilai / Dokumen)',
                'deposit_note' => 'Logged by Officer Petrus Manullang (Morning Shift, 09:15).',
                'hidden_detail' => 'Clear vertical badge pouch on a navy lanyard strap; student ID verified against campus roster.',
                'is_sensitive' => true,
                'photo_file' => 'found-02-ktm-lanyard.jpg',
                'tags' => ['ktm', 'lanyard', 'idcard'],
            ],
            [
                'author' => 'joshua.santoso@student.uph.edu',
                'category' => 'Personal Accessories',
                'type' => 'found',
                'title' => 'Corkcicle Sport Canteen 20oz Slate Blue',
                'description' => 'Left unattended on the quiet reading desk facing the courtyard for over two hours. Matte slate blue bottle with stainless steel cap, brought down to the lobby desk.',
                'building' => 'Perpustakaan UPH',
                'floor_detail' => 'Floor 2, Quiet Reading Zone',
                'days_ago' => 3,
                'hours_ago' => 4,
                'custody_location' => 'Lobby Gedung B',
                'deposit_note' => 'Left with Lobby Staff and logged with Officer Bambang Prasetyo at 17:10.',
                'hidden_detail' => 'Small circular campus orientation sticker on the underside and a faint scuff near the logo.',
                'is_sensitive' => false,
                'photo_file' => 'found-03-corkcicle.jpg',
                'tags' => ['tumbler', 'corkcicle', 'bottle'],
            ],
            [
                'author' => 'yohanes.sutanto@uph.edu',
                'category' => 'Electronics & Gadgets',
                'type' => 'found',
                'title' => 'Apple Pencil (2nd Gen) with White Silicone Sleeve',
                'description' => 'Discovered under the front-row lecture bench after the evening Business Law session. Stored safely at the Building C/D security post.',
                'building' => 'Building C',
                'floor_detail' => 'Floor 3, Room C305',
                'days_ago' => 4,
                'hours_ago' => 5,
                'custody_location' => 'Pos Keamanan Gedung C / D',
                'deposit_note' => 'Received by Officer Yohanes Sutanto (Evening Shift, 19:20).',
                'hidden_detail' => 'Custom engraved nickname visible under the white silicone grip sleeve.',
                'is_sensitive' => false,
                'photo_file' => 'found-04-apple-pencil.jpg',
                'tags' => ['apple-pencil', 'stylus', 'ipad', 'electronics'],
            ],
            [
                'author' => 'michelle.gunawan@student.uph.edu',
                'category' => 'Books & Stationery',
                'type' => 'found',
                'title' => 'Casio fx-991EX ClassWiz Scientific Calculator',
                'description' => 'Found inside the desk tray after the Engineering Mathematics quiz. Slide-on protective cover is intact and the solar/battery display works normally.',
                'building' => 'Building D',
                'floor_detail' => 'Floor 2, Room D204',
                'days_ago' => 5,
                'hours_ago' => 6,
                'custody_location' => 'Lobby Gedung D / F',
                'deposit_note' => 'Deposited at Lobby D/F desk with Officer Antonius Situmorang (12:30).',
                'hidden_detail' => 'Faint pencil formula notes written on the inside of the black slide cover.',
                'is_sensitive' => false,
                'photo_file' => 'found-05-calculator.jpg',
                'tags' => ['calculator', 'casio', 'stationery'],
            ],
            [
                'author' => 'timothy.tampubolon@student.uph.edu',
                'category' => 'Personal Accessories',
                'type' => 'found',
                'title' => 'Honda Car Smart Key Fob with Brass House Key',
                'description' => 'Found on the wooden bench near the beverage counter during lunch rush. Includes a black Honda keyless remote, a Yale brass key, and a silver carabiner on a brown leather strap.',
                'building' => 'Food Junction',
                'floor_detail' => 'Ground Floor, Near Beverage Counter',
                'days_ago' => 6,
                'hours_ago' => 1,
                'custody_location' => 'Pos Keamanan Utama (Main Gate)',
                'deposit_note' => 'Handed over to Officer Petrus Manullang at Main Gate (13:50).',
                'hidden_detail' => 'Brown leather key strap has stamped lettering and a brass rivet clasp.',
                'is_sensitive' => false,
                'photo_file' => 'found-06-honda-key.jpg',
                'tags' => ['keys', 'honda', 'keychain'],
            ],
            [
                'author' => 'antonius.situmorang@uph.edu',
                'category' => 'Identity Cards (KTM/KTP/SIM)',
                'type' => 'found',
                'title' => 'Dark Brown Leather Bifold Wallet with SIM & Bank Cards',
                'description' => 'Picked up near the East Parking tap-in gate and turned over to Security. Card numbers and ID details are protected and only verified in person.',
                'building' => 'Lainnya',
                'floor_detail' => 'East Parking Gate, Tap-In Lane',
                'days_ago' => 7,
                'hours_ago' => 4,
                'custody_location' => 'Gudang Lost & Found — Lemari Terkunci (Barang Bernilai / Dokumen)',
                'deposit_note' => 'Secured by Officer Antonius Situmorang in locked cabinet (16:05).',
                'hidden_detail' => 'Contains an Indonesian driving license (SIM A), an orange debit card, and two navy tap cards.',
                'is_sensitive' => true,
                'photo_file' => 'found-07-leather-wallet.jpg',
                'tags' => ['wallet', 'cards', 'idcard'],
            ],
            [
                'author' => 'hendro.wibowo@uph.edu',
                'category' => 'Electronics & Gadgets',
                'type' => 'found',
                'title' => 'UGREEN 65W GaN USB-C Charger Adapter',
                'description' => 'Found in the auditorium back row after a guest seminar and logged on behalf of an anonymous finder. Includes a white USB-C cable neatly tied with a green UGREEN velcro strap.',
                'building' => 'Building A',
                'floor_detail' => 'Floor 3, Lecture Hall A301',
                'months_ago' => 3,
                'days_ago' => 4,
                'hours_ago' => 2,
                'custody_location' => 'Gudang Lost & Found — Rak Priority/Recent (Bulan 1-3)',
                'deposit_note' => 'Logged by Officer Hendro Wibowo (Morning Shift).',
                'hidden_detail' => 'US-style foldable two-prong plug with faint initials scratched near the 65W GaN label.',
                'is_sensitive' => false,
                'photo_file' => 'found-08-ugreen-charger.jpg',
                'tags' => ['charger', 'ugreen', 'usb-c', 'laptop'],
            ],
            [
                'author' => 'felicia.setiawan@student.uph.edu',
                'category' => 'Clothing & Apparel',
                'type' => 'lost',
                'title' => 'White Long-Sleeve Chemistry Lab Coat (Size S)',
                'description' => 'Left on the wooden hallway bench outside Lab F204 after afternoon practicum. Has a stitched chest pocket, classic collar, and white plastic buttons.',
                'building' => 'Building F',
                'floor_detail' => 'Floor 2, Corridor Outside Lab F204',
                'days_ago' => 1,
                'hours_ago' => 5,
                'photo_file' => 'lost-09-lab-coat.jpg',
                'tags' => ['labcoat', 'apparel', 'chemistry'],
            ],
            [
                'author' => 'natasha.limanto@student.uph.edu',
                'category' => 'Electronics & Gadgets',
                'type' => 'lost',
                'title' => 'Sony WF-1000XM5 Wireless Earbuds (Black Case)',
                'description' => 'Slipped out of my tote bag either near the second-floor charging desks or on the stairwell down to the lobby. Case is matte black with copper-gold mic accents on the earbuds.',
                'building' => 'Perpustakaan UPH',
                'floor_detail' => 'Floor 2, Window Study Desks',
                'days_ago' => 2,
                'hours_ago' => 6,
                'photo_file' => 'lost-10-sony-earbuds.jpg',
                'tags' => ['earbuds', 'sony', 'audio', 'electronics'],
            ],
            [
                'author' => 'daniel.hutapea@student.uph.edu',
                'category' => 'Personal Accessories',
                'type' => 'lost',
                'title' => 'Silver Frame Prescription Glasses with Grey Fabric Case',
                'description' => 'Misplaced together with its dark grey woven fabric zippered hard case after the morning Design Studio session. Really need these for class—please message if found.',
                'building' => 'Building B',
                'floor_detail' => 'Floor 5, Studio B502',
                'days_ago' => 3,
                'hours_ago' => 5,
                'photo_file' => 'lost-11-glasses.jpg',
                'tags' => ['glasses', 'eyewear', 'case'],
            ],
            [
                'author' => 'jonathan.hartono@student.uph.edu',
                'category' => 'Others',
                'custom_category' => 'Sports Equipment',
                'type' => 'lost',
                'title' => 'Yonex Badminton Racket with Neon Green Grip & Carry Bag',
                'description' => 'Forgot it leaning against the wooden bleachers in front of its black zippered Yonex racket bag after evening badminton club practice. Has bright neon green grip tape.',
                'building' => 'Lainnya',
                'floor_detail' => 'UPH Sport Center, Court 2 Bleachers',
                'days_ago' => 4,
                'hours_ago' => 2,
                'photo_file' => 'lost-12-badminton-racket.jpg',
                'tags' => ['badminton', 'yonex', 'sports'],
            ],
            [
                'author' => 'rachel.lengkong@student.uph.edu',
                'category' => 'Books & Stationery',
                'type' => 'lost',
                'title' => 'Forest Green A5 Hardcover Notebook + Clear Gel Pen',
                'description' => 'Contains handwritten design notes and floor plan sketches for this semester. Held closed with a green elastic band and a frosted clear gel pen clipped to the side.',
                'building' => 'Building C',
                'floor_detail' => 'Floor 2, Corridor Bench Outside C202',
                'days_ago' => 5,
                'hours_ago' => 8,
                'photo_file' => 'lost-13-sketchbook.jpg',
                'tags' => ['notebook', 'sketchbook', 'stationery'],
            ],
        ];

        $tagCache = [];
        foreach ($postSpecs as $spec) {
            $createdAt = now()
                ->subMonths($spec['months_ago'] ?? 0)
                ->subDays($spec['days_ago'] ?? 0)
                ->subHours($spec['hours_ago'] ?? 0);

            $isFound = $spec['type'] === 'found';
            $isSensitive = $spec['is_sensitive'] ?? false;
            $photoPath = $this->storeSeedPhoto($spec['photo_file'] ?? null, $isSensitive);

            $item = Item::create([
                'user_id' => $accountsByEmail[$spec['author']]->id,
                'category_id' => $categoryMap[$spec['category']],
                'custom_category' => $spec['custom_category'] ?? null,
                'type' => $spec['type'],
                'status' => 'open',
                'title' => $spec['title'],
                'description' => $spec['description'],
                'building' => $spec['building'],
                'floor_detail' => $spec['floor_detail'],
                'event_date' => $createdAt->toDateString(),
                'photo_path' => $photoPath,
                'is_sensitive' => $isSensitive,
                'custody_location' => $isFound ? $spec['custody_location'] : null,
                'deposit_note' => $isFound ? $spec['deposit_note'] : null,
                'hidden_detail' => $isFound ? ($spec['hidden_detail'] ?? null) : null,
                'move_due_at' => $createdAt->copy()->addMonths($shelfMoveMonths),
                'expires_at' => $createdAt->copy()->addMonths($expirationMonths),
                'is_hidden' => false,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $tagIds = [];
            foreach ($spec['tags'] as $tagName) {
                $tagCache[$tagName] ??= Tag::firstOrCreate(['name' => $tagName])->id;
                $tagIds[] = $tagCache[$tagName];
            }

            $item->tags()->sync($tagIds);
        }
    }

    /**
     * Copy a seed photo into public or private local storage according to sensitivity.
     */
    private function storeSeedPhoto(?string $filename, bool $isSensitive): ?string
    {
        if ($filename === null) {
            return null;
        }

        $sourcePath = database_path('seeders/images/'.$filename);
        if (! is_file($sourcePath)) {
            return null;
        }

        $disk = $isSensitive ? 'local' : 'public';
        $targetPath = ($isSensitive ? 'items/sensitive/' : 'items/').$filename;
        Storage::disk($disk)->put($targetPath, (string) file_get_contents($sourcePath));

        return $targetPath;
    }
}
