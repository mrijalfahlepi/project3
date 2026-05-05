<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'      => 'Mulai ngoding PHP nich',
                'slug'       => 'mulai-ngoding-php-nich',
                'author'     => 'John Doe',
                'content'    => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam perferendis commodi tenetur quos ducimus repellat nulla, nam magni. Commodi iusto ad harum voluptas exercitationem facere eos earum laboriosam excepturi quas?',
                'status'     => 'published',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title'      => 'Jadi paham CSS dan JS',
                'slug'       => 'jadi-paham-css-dan-js',
                'author'     => 'Jane Doe',
                'content'    => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam perferendis commodi tenetur quos ducimus repellat nulla, nam magni. Commodi iusto ad harum voluptas exercitationem facere eos earum laboriosam excepturi quas?',
                'status'     => 'published',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title'      => 'Codeigniter asyik juga kok',
                'slug'       => 'codeigniter-asyik-juga-kok',
                'author'     => 'John Doe',
                'content'    => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam perferendis commodi tenetur quos ducimus repellat nulla, nam magni. Commodi iusto ad harum voluptas exercitationem facere eos earum laboriosam excepturi quas?',
                'status'     => 'published',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert using Query Builder
        $this->db->table('posts')->insertBatch($data);
    }
}
