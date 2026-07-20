<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create([
            'name' => 'Deluxe Room',
            'badge' => 'MOST POPULAR',
            'price' => 45000,
            'size' => '32 sq m',
            'capacity' => 2,
            'bed_type' => '1 King Bed',
            'description' => 'A cozy retreat with wood-panel accents and plush bedding, perfect for solo travelers or couples.',
            'long_description' => 'The Deluxe Room combines warm wood-tone interiors with modern comfort. Featuring a plush king-size bed, premium linens, and a spacious work area, it is the ideal choice for travelers seeking both relaxation and productivity. Large windows fill the room with natural light, while the en-suite bathroom offers a rainfall shower and luxury toiletries.',
            'images' => ['/images/48688r2142814_S.jpg', '/images/gallery-2.jpg', '/images/gallery-1.jpg'],
            'amenities' => ['Free Wi-Fi', 'Air Conditioning', 'Breakfast Included', 'Smart TV', 'Mini Bar', 'Room Service', 'Daily Housekeeping', 'City View'],
        ]);

        Room::create([
            'name' => 'Junior Suite',
            'badge' => null,
            'price' => 75000,
            'size' => '45 sq m',
            'capacity' => 2,
            'bed_type' => '1 King Bed',
            'description' => 'A spacious suite with a separate sitting area, ideal for extended stays and business travelers.',
            'long_description' => 'Our Junior Suite offers a generous layout with a dedicated lounge area separate from the sleeping quarters. Perfect for extended business trips or a relaxed getaway, the suite includes a work desk, a cozy reading nook, and floor-to-ceiling windows overlooking the city.',
            'images' => ['/images/48688r3142815_S.jpg', '/images/gallery-2.jpg', '/images/gallery-3.jpg'],
            'amenities' => ['Free Wi-Fi', 'Air Conditioning', 'Breakfast Included', 'Smart TV', 'Mini Bar', 'Room Service', 'Sitting Area', 'City View'],
        ]);

        Room::create([
            'name' => 'Grand Suite',
            'badge' => 'BEST VALUE',
            'price' => 120000,
            'size' => '65 sq m',
            'capacity' => 3,
            'bed_type' => '1 King Bed + Sofa Bed',
            'description' => 'Elegant furnishings and a private lounge area, offering a premium experience for discerning guests.',
            'long_description' => 'The Grand Suite is designed for guests who expect nothing less than excellence. With a private lounge, elegant furnishings, and panoramic ocean views, this suite delivers a truly premium stay. The marble bathroom features a deep soaking tub and separate rainfall shower.',
            'images' => ['/images/48688r2142810_S.jpg', '/images/gallery-3.jpg', '/images/gallery-1.jpg'],
            'amenities' => ['Free Wi-Fi', 'Air Conditioning', 'Breakfast Included', 'Smart TV', 'Mini Bar', 'Room Service', 'Private Lounge', 'Ocean View'],
        ]);

        Room::create([
            'name' => 'Presidential Suite',
            'badge' => 'EXCLUSIVE',
            'price' => 250000,
            'size' => '110 sq m',
            'capacity' => 4,
            'bed_type' => '2 King Beds',
            'description' => 'Our most luxurious accommodation, featuring a dining area, private terrace, and butler service.',
            'long_description' => 'The pinnacle of Paradise Grand hospitality. This expansive suite features a formal dining area, private terrace with panoramic views, a fully stocked private bar, and dedicated 24-hour butler service. Every detail has been curated to deliver an unforgettable stay for our most discerning guests.',
            'images' => ['/images/48688ro142816_S.jpg', '/images/gallery-1.jpg', '/images/gallery-3.jpg'],
            'amenities' => ['Free Wi-Fi', 'Air Conditioning', 'Breakfast Included', 'Smart TV', 'Private Bar', 'Butler Service', 'Private Terrace', 'Panoramic View'],
        ]);

        Room::create([
            'name' => 'Ocean View Room',
            'badge' => 'NEW',
            'price' => 60000,
            'size' => '38 sq m',
            'capacity' => 2,
            'bed_type' => '1 King Bed',
            'description' => 'Wake up to breathtaking ocean views from your private balcony, with soft coastal-inspired decor.',
            'long_description' => 'Wake up to the sound of waves in this coastal-inspired room. A private balcony frames uninterrupted ocean views, while soft blues and natural textures create a calming, beach-house atmosphere throughout.',
            'images' => ['/images/room-ocean-view.jpg', '/images/gallery-5.jpg', '/images/gallery-3.jpg'],
            'amenities' => ['Free Wi-Fi', 'Air Conditioning', 'Breakfast Included', 'Smart TV', 'Mini Bar', 'Private Balcony', 'Ocean View'],
        ]);

        Room::create([
            'name' => 'Family Suite',
            'badge' => null,
            'price' => 95000,
            'size' => '58 sq m',
            'capacity' => 5,
            'bed_type' => '1 King Bed + 2 Twin Beds',
            'description' => 'Two connecting rooms with extra bedding, perfect for families traveling together.',
            'long_description' => 'Designed with families in mind, this suite features two connecting rooms, extra bedding for children, and a range of family-friendly amenities. The garden view and spacious layout make it easy for the whole family to relax together.',
            'images' => ['/images/room-family-suite.jpg', '/images/gallery-2.jpg', '/images/gallery-1.jpg'],
            'amenities' => ['Free Wi-Fi', 'Air Conditioning', 'Breakfast Included', 'Smart TV', 'Mini Fridge', 'Connecting Rooms', 'Kids Amenities', 'Garden View'],
        ]);
    }
}