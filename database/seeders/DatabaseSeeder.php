<?php

namespace Database\Seeders;

use App\Models\{User, Setting, AcademicYear, Semester, SchoolClass, Subject, PostCategory, Teacher, Student};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles & permissions first so they can be assigned below
        $this->call(RolesAndPermissionsSeeder::class);
        // ─── 1. Admin User ───
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $admin->assignRole('superadmin');
        }

        // ─── 2. School Settings ───
        $settings = [
            ['key' => 'school_name', 'value' => 'SMP Muhammadiyah 1 Majalaya', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'school_npsn', 'value' => '20100001', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'school_address', 'value' => 'Jl. Pendidikan No. 1', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'school_phone', 'value' => '021-1234567', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'school_email', 'value' => 'info@smpn1.sch.id', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'school_website', 'value' => 'https://smpn1.sch.id', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'vision', 'value' => 'Menjadi sekolah unggul yang menghasilkan lulusan berkarakter, berprestasi, dan berwawasan global.', 'group' => 'identity', 'type' => 'textarea'],
            ['key' => 'mission', 'value' => json_encode([
                'Menyelenggarakan pendidikan yang berkualitas',
                'Mengembangkan potensi siswa secara optimal',
                'Membangun karakter siswa yang berakhlak mulia',
                'Meningkatkan kompetensi tenaga pendidik',
            ]), 'group' => 'identity', 'type' => 'json'],
            ['key' => 'principal_name', 'value' => 'Yana Maulana S.tr., M.M.', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'accreditation', 'value' => 'A', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'founded_year', 'value' => '1985', 'group' => 'identity', 'type' => 'text'],
        ];

        foreach ($settings as $s) {
            Setting::create($s);
        }

        // ─── 3. Academic Year & Semesters ───
        $year = AcademicYear::create([
            'name' => '2025/2026', 'start_date' => '2025-07-14', 'end_date' => '2026-06-20', 'is_active' => true,
        ]);

        $sem1 = Semester::create([
            'academic_year_id' => $year->id, 'name' => 'Ganjil',
            'start_date' => '2025-07-14', 'end_date' => '2025-12-20', 'is_active' => false,
        ]);
        $sem2 = Semester::create([
            'academic_year_id' => $year->id, 'name' => 'Genap',
            'start_date' => '2026-01-05', 'end_date' => '2026-06-20', 'is_active' => true,
        ]);

        // ─── 4. Classes ───
        $classes = [];
        foreach (['VII' => ['VII-A', 'VII-B', 'VII-C'], 'VIII' => ['VIII-A', 'VIII-B', 'VIII-C'], 'IX' => ['IX-A', 'IX-B', 'IX-C']] as $grade => $names) {
            foreach ($names as $name) {
                $classes[$name] = SchoolClass::create([
                    'name' => $name, 'grade_level' => $grade, 'academic_year_id' => $year->id, 'capacity' => 32,
                ]);
            }
        }

        // ─── 5. Subjects ───
        $subjectData = [
            ['name' => 'Matematika', 'code' => 'MTK', 'credits' => 5],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'credits' => 4],
            ['name' => 'Bahasa Inggris', 'code' => 'BIG', 'credits' => 4],
            ['name' => 'IPA (Ilmu Pengetahuan Alam)', 'code' => 'IPA', 'credits' => 5],
            ['name' => 'IPS (Ilmu Pengetahuan Sosial)', 'code' => 'IPS', 'credits' => 4],
            ['name' => 'Pendidikan Agama Islam', 'code' => 'PAI', 'credits' => 3],
            ['name' => 'PPKn', 'code' => 'PKN', 'credits' => 3],
            ['name' => 'Seni Budaya', 'code' => 'SBD', 'credits' => 2],
            ['name' => 'PJOK', 'code' => 'PJK', 'credits' => 2],
            ['name' => 'Informatika', 'code' => 'INF', 'credits' => 2],
        ];

        foreach ($subjectData as $s) {
            Subject::create(array_merge($s, ['grade_level' => 'all', 'is_active' => true]));
        }

        // ─── 6. Sample Teachers ───
        $teacherData = [
            ['name' => 'Sari Dewi, S.Pd', 'email' => 'sari@sekolah.id', 'specialty' => 'Matematika', 'gender' => 'P'],
            ['name' => 'Dedi Kurniawan, S.Pd', 'email' => 'dedi@sekolah.id', 'specialty' => 'Bahasa Indonesia', 'gender' => 'L'],
            ['name' => 'Rina Hartati, M.Pd', 'email' => 'rina@sekolah.id', 'specialty' => 'IPA', 'gender' => 'P'],
        ];

        foreach ($teacherData as $t) {
            $user = User::create([
                'name' => $t['name'], 'email' => $t['email'],
                'password' => Hash::make('password'), 'is_active' => true,
            ]);
            if (class_exists(\Spatie\Permission\Models\Role::class)) {
                $user->assignRole('guru');
            }
            Teacher::create([
                'user_id' => $user->id, 'subject_specialty' => $t['specialty'],
                'gender' => $t['gender'], 'education_level' => 'S1', 'status' => 'PNS',
            ]);
        }

        // ─── 7. Sample Students ───
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => "Siswa Contoh {$i}", 'email' => "siswa{$i}@sekolah.id",
                'password' => Hash::make('password'), 'is_active' => true,
            ]);
            if (class_exists(\Spatie\Permission\Models\Role::class)) {
                $user->assignRole('siswa');
            }
            Student::create([
                'user_id' => $user->id, 'nisn' => sprintf('00%08d', $i),
                'nis' => sprintf('%04d', $i), 'class_id' => $classes['VII-A']->id,
                'entry_year' => 2025, 'gender' => $i % 2 === 0 ? 'P' : 'L',
            ]);
        }

        // ─── 8. Post Categories ───
        foreach (['Berita', 'Pengumuman', 'Artikel', 'Prestasi'] as $cat) {
            PostCategory::create(['name' => $cat, 'slug' => \Str::slug($cat)]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('   Admin: admin@sekolah.id / password');
        $this->command->info('   Teacher: sari@sekolah.id / password');
        $this->command->info('   Student: siswa1@sekolah.id / password (NISN: 0000000001)');
        
        $this->call([
            DummyDataSeeder::class
        ]);
    }
}
