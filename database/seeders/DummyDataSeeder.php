<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Facility;
use App\Models\Achievement;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Agenda;
use App\Models\Extracurricular;
use App\Models\Download;
use App\Models\AcademicYear;
use App\Models\Semester;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Schedule;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        // Ensure we have an admin or teacher to attribute data to
        $author = User::role('superadmin')->first() ?? User::first();

        // 1. POSTS (Berita)
        $this->command->info('Seeding Posts...');
        $categories = PostCategory::all();
        if ($categories->count() > 0) {
            for ($i = 0; $i < 12; $i++) {
                $title = $faker->sentence(rand(4, 8));
                Post::create([
                    'title' => $title,
                    'slug' => Str::slug($title) . '-' . Str::random(4),
                    'content' => '<p>' . implode('</p><p>', $faker->paragraphs(4)) . '</p>',
                    'excerpt' => $faker->text(150),
                    'featured_image' => null, // null will trigger fallback on frontend, but we can store just dummy urls
                    'category_id' => $categories->random()->id,
                    'author_id' => $author->id,
                    'status' => 'published',
                    'is_pinned' => $i < 2,
                    'view_count' => rand(10, 500),
                    'published_at' => Carbon::now()->subDays(rand(1, 60)),
                    'created_at' => Carbon::now()->subDays(rand(1, 60)),
                ]);
            }
        }

        // 2. FACILITIES
        $this->command->info('Seeding Facilities...');
        $facilities = [
            ['name' => 'Laboratorium Komputer', 'cat' => 'lab', 'desc' => 'Dilengkapi dengan 40 PC spesifikasi tinggi, AC, dan koneksi internet fiber optic 100Mbps.'],
            ['name' => 'Perpustakaan Digital', 'cat' => 'library', 'desc' => 'Koleksi e-book ribuan judul dan buku cetak dari berbagai penerbit terkemuka.'],
            ['name' => 'Lapangan Olahraga', 'cat' => 'sport', 'desc' => 'Fasilitas lapangan basket, voli, dan futsal berstandar nasional.'],
            ['name' => 'Laboratorium IPA', 'cat' => 'lab', 'desc' => 'Alat peraga lengkap untuk eksperimen fisika, biologi, dan kimia.'],
            ['name' => 'Masjid Sekolah', 'cat' => 'other', 'desc' => 'Ruang ibadah yang luas, bersih, dan nyaman berkapasitas 500 jamaah.'],
            ['name' => 'Ruang Kelas Multimedia', 'cat' => 'class', 'desc' => 'Dilengkapi dengan smart board, proyektor, dan sistem audio kelas.'],
        ];

        foreach ($facilities as $fac) {
            \App\Models\Facility::firstOrCreate(
                ['slug' => \Str::slug($fac['name'])],
                [
                    'name' => $fac['name'],
                    'description' => $fac['desc'],
                    'category' => $fac['cat'],
                    'capacity' => rand(30, 500),
                    'condition' => 'good',
                ]
            );
        }

        // 3. ACHIEVEMENTS
        $this->command->info('Seeding Achievements...');
        $achievements = [
            ['title' => 'Juara 1 Olimpiade Matematika (OSN)', 'level' => 'national', 'cat' => 'academic', 'desc' => 'Medali emas dalam Olimpiade Sains Nasional tingkat SMP tahun 2025.'],
            ['title' => 'Juara 2 Lomba Robotik', 'level' => 'international', 'cat' => 'non-academic', 'desc' => 'Meraih perak pada ajang Asian Youth Robotic Championship di Singapura.'],
            ['title' => 'Juara Umum Pramuka', 'level' => 'province', 'cat' => 'non-academic', 'desc' => 'Piala Bergilir Gubernur Jawa Barat untuk kategori penggalang berprestasi.'],
            ['title' => 'Juara 1 Cerdas Cermat PAI', 'level' => 'city', 'cat' => 'academic', 'desc' => 'Menjuarai lomba PAI dan MTQ tingkat Kabupaten.'],
            ['title' => 'Medali Emas Pencak Silat', 'level' => 'national', 'cat' => 'non-academic', 'desc' => 'Kejuaraan Nasional Tapak Suci Kategori Remaja.'],
        ];

        foreach ($achievements as $ach) {
            Achievement::create([
                'title' => $ach['title'],
                'description' => $ach['desc'],
                'level' => $ach['level'],
                'category' => $ach['cat'],
                'date' => Carbon::now()->subMonths(rand(1, 12)),
                'participants' => [$faker->name, $faker->name],
            ]);
        }

        // 4. Agendas
        $this->command->info('Seeding Agendas...');
        $agendas = [
            ['title' => 'Ujian Akhir Semester Genap', 'desc' => 'Pelaksanaan Ulangan Kenaikan Kelas (UKK) tahun ajaran 2025/2026.', 'type' => 'exam', 'loc' => 'Ruang Kelas'],
            ['title' => 'Peringatan Hari Guru Nasional', 'desc' => 'Upacara bendera dan pentas seni dalam rangka memperingati Hari Guru.', 'type' => 'event', 'loc' => 'Lapangan Utama'],
            ['title' => 'Rapat Orang Tua Murid', 'desc' => 'Pembagian buku laporan pendidikan (Rapor) semester ganjil.', 'type' => 'meeting', 'loc' => 'Aula Sekolah'],
            ['title' => 'Penerimaan Peserta Didik Baru (PPDB)', 'desc' => 'Pembukaan pendaftaran PPDB jalur prestasi dan zonasi.', 'type' => 'event', 'loc' => 'Online & Sekretariat PPDB'],
        ];

        foreach ($agendas as $index => $ag) {
            Agenda::create([
                'title' => $ag['title'],
                'description' => $ag['desc'],
                'location' => $ag['loc'],
                'start_date' => Carbon::now()->addDays($index * 15 + rand(1, 5)),
                'type' => $ag['type'],
                'is_public' => true,
                'created_by' => $author->id,
            ]);
        }

        // 5. Galleries & Images
        $this->command->info('Seeding Galleries...');
        for ($g = 1; $g <= 3; $g++) {
            $gallery = Gallery::create([
                'title' => 'Dokumentasi ' . $faker->words(3, true),
                'slug' => 'dokumentasi-' . Str::slug($faker->words(2, true)) . '-' . Str::random(4),
                'description' => 'Foto-foto kegiatan ' . $faker->sentence(6),
                'category' => 'Kegiatan Sekolah',
                'event_date' => Carbon::now()->subDays(rand(10, 60)),
                'is_published' => true,
                'created_by' => $author->id,
            ]);

            // Assuming we aren't uploading actual files, the frontend can use fallback logic 
            // if we don't have db records for GalleryImage, but we can also insert dummy records.
            for ($img = 1; $img <= 3; $img++) {
                GalleryImage::create([
                    'gallery_id' => $gallery->id,
                    'image_path' => 'dummy', // frontend handles dummy well or we can use fake URLs if implemented
                    'caption' => $faker->sentence(4),
                ]);
            }
        }

        // 6. Extracurriculars
        $this->command->info('Seeding Extracurriculars...');
        $ekskul = [
            ['name' => 'Pramuka (Wajib)', 'desc' => 'Kegiatan kepramukaan wajib bagi seluruh siswa kelas 7 dan 8.'],
            ['name' => 'Paskibra', 'desc' => 'Pasukan Pengibar Bendera Pusaka untuk kedisiplinan dan jiwa nasionalisme.'],
            ['name' => 'PMR', 'desc' => 'Palang Merah Remaja Unit SMPN 1.'],
            ['name' => 'Tapak Suci', 'desc' => 'Seni bela diri pencak silat perguruan Tapak Suci Putera Muhammadiyah.'],
            ['name' => 'Robotik', 'desc' => 'Ekstrakurikuler teknologi dan pemrograman dasar serta perakitan robot.'],
        ];

        foreach ($ekskul as $ek) {
            Extracurricular::create([
                'name' => $ek['name'],
                'slug' => Str::slug($ek['name']),
                'description' => $ek['desc'],
                'schedule' => 'Setiap Sabtu, 08:00 - 11:00',
                'is_active' => true,
            ]);
        }

        // 7. Downloads
        $this->command->info('Seeding Downloads...');
        $downloads = [
            ['title' => 'Kalender Akademik 2025/2026', 'desc' => 'Jadwal lengkap kegiatan sekolah 1 tahun penuh.', 'type' => 'PDF', 'cat' => 'document'],
            ['title' => 'Brosur PPDB 2026', 'desc' => 'Informasi pendaftaran, syarat, dan rincian biaya peserta didik baru.', 'type' => 'PDF', 'cat' => 'other'],
            ['title' => 'Tata Tertib Siswa', 'desc' => 'Buku pedoman kedisiplinan dan tata tertib SMPN 1.', 'type' => 'PDF', 'cat' => 'document'],
        ];

        foreach ($downloads as $dl) {
            Download::create([
                'title' => $dl['title'],
                'description' => $dl['desc'],
                'file_path' => 'dummy.pdf', // Or let fallback works
                'file_type' => $dl['type'],
                'file_size' => rand(1024, 5000), // KB
                'category' => $dl['cat'],
                'is_public' => true,
                'uploaded_by' => $author->id,
            ]);
        }

        // ═══ 8. SCHEDULES (uses academic data already seeded by DatabaseSeeder) ═══
        $this->command->info('Seeding Schedules...');
        $teachers = Teacher::all();
        $year = AcademicYear::where('is_active', true)->first();
        $semester = Semester::where('is_active', true)->first();
        $classes = SchoolClass::all();
        $subjects = Subject::all();

        if ($year && $semester && $classes->count() > 0 && $subjects->count() > 0) {
            // Assign homeroom teachers to classes
            foreach ($classes as $i => $cls) {
                if ($teachers->count() > $i && !$cls->homeroom_teacher_id) {
                    $cls->update(['homeroom_teacher_id' => $teachers[$i]->user_id]);
                }
            }

            // Assign teachers to subjects
            foreach ($subjects as $i => $sub) {
                if ($teachers->count() > 0 && !$sub->teacher_id) {
                    $sub->update(['teacher_id' => $teachers[$i % $teachers->count()]->user_id]);
                }
            }

            // Create sample schedules for first 3 classes, Mon-Fri
            $times = [['07:30','08:50'],['09:00','10:20'],['10:30','11:50']];
            $defaultTeacher = $teachers->first()->user_id ?? $author->id;
            for ($ci = 0; $ci < min(3, $classes->count()); $ci++) {
                for ($day = 1; $day <= 5; $day++) {
                    $slot = $times[$day % 3];
                    $sub = $subjects[($ci + $day) % $subjects->count()];
                    Schedule::create([
                        'class_id' => $classes[$ci]->id,
                        'subject_id' => $sub->id,
                        'teacher_id' => $sub->teacher_id ?? $defaultTeacher,
                        'day_of_week' => $day,
                        'start_time' => $slot[0],
                        'end_time' => $slot[1],
                        'room' => 'R.' . ($ci + 1) . '0' . $day,
                        'semester_id' => $semester->id,
                    ]);
                }
            }
        }

        // ═══ 9. PHASE 2 ACADEMIC DATA (Grades, Attendance, Report Cards) ═══
        $this->command->info('Seeding Grades, Attendance, and Report Cards...');
        $students = \App\Models\Student::with('class')->get();
        
        if ($students->count() > 0 && $subjects->count() > 0 && $year && $semester) {
            $now = now();
            // Seed 1 week of attendance for first 5 students
            for ($stIdx = 0; $stIdx < min(5, $students->count()); $stIdx++) {
                $st = $students[$stIdx];
                for ($day = 1; $day <= 5; $day++) {
                    $date = $now->copy()->subDays(10 - $day)->format('Y-m-d');
                    // Random status, mostly present
                    $statusPool = ['present', 'present', 'present', 'present', 'present', 'late', 'sick', 'excused'];
                    $status = $statusPool[array_rand($statusPool)];
                    
                    \App\Models\Attendance::firstOrCreate([
                        'student_id' => $st->id,
                        'date' => $date
                    ], [
                        'class_id' => $st->class_id ?? $classes->first()->id,
                        'status' => $status,
                        'recorded_by' => $author->id,
                    ]);
                }

                // Seed some grades for each subject
                $totalScoreSum = 0;
                foreach ($subjects->take(4) as $sub) {
                    $score = rand(75, 95);
                    $totalScoreSum += $score;
                    \App\Models\Grade::create([
                        'student_id' => $st->id,
                        'subject_id' => $sub->id,
                        'semester_id' => $semester->id,
                        'type' => 'final',
                        'score' => $score,
                        'graded_by' => $sub->teacher_id ?? $author->id,
                        'graded_at' => $now,
                    ]);
                    \App\Models\Grade::create([
                        'student_id' => $st->id,
                        'subject_id' => $sub->id,
                        'semester_id' => $semester->id,
                        'type' => 'midterm',
                        'score' => rand(70, 90),
                        'graded_by' => $sub->teacher_id ?? $author->id,
                        'graded_at' => $now->copy()->subDays(60),
                    ]);
                }

                // Create a Report Card
                \App\Models\ReportCard::firstOrCreate([
                    'student_id' => $st->id,
                    'semester_id' => $semester->id
                ], [
                    'class_id' => $st->class_id ?? $classes->first()->id,
                    'total_score' => $totalScoreSum,
                    'rank' => rand(1, 10),
                    'status' => 'published',
                    'teacher_notes' => 'Tetap semangat belajar dan tingkatkan terus prestasimu!',
                    'generated_at' => $now,
                ]);
            }
        }

        $this->command->info('✅ All dummy data seeded successfully!');
    }
}
