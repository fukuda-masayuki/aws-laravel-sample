<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        DB::transaction(function () {
            $members = [
                ['高橋 美咲', 'demo', '営業企画部'],
                ['佐藤 健太', 'k.sato', '営業一部'],
                ['木村 結衣', 'y.kimura', '営業二部'],
                ['田中 直樹', 'n.tanaka', '営業一部'],
                ['鈴木 葵', 'a.suzuki', 'カスタマーサクセス部'],
                ['林 翔太', 's.hayashi', '営業二部'],
            ];
            $owners = [];
            foreach ($members as [$name, $alias, $department]) {
                $owners[] = User::firstOrCreate(['email' => $alias.'@example.com'], [
                    'name' => $name,
                    'department' => $department,
                    'password' => $alias === 'demo' ? 'demo1234' : Str::random(48),
                ]);
            }

            $rows = [
                ['株式会社青葉デザイン', '伊藤 さくら', 'ito', 'active', 0],
                ['ミナト商事株式会社', '山本 大輔', 'yamamoto', 'negotiating', 1],
                ['株式会社ソラノワ', '中村 優花', 'nakamura', 'lead', 2],
                ['合同会社ノースリンク', '小林 翔', 'kobayashi', 'active', 3],
                ['株式会社森と暮らし', '加藤 千尋', 'kato', 'negotiating', 0],
                ['光洋テクノロジー株式会社', '渡辺 悠斗', 'watanabe', 'paused', 4],
                ['白波フーズ株式会社', '石井 真帆', 'ishii', 'active', 1],
                ['株式会社つむぎ', '吉田 亮', 'yoshida', 'lead', 5],
                ['株式会社朝日工務店', '斎藤 一郎', 'saito', 'active', 3],
                ['株式会社ひだまり出版', '小川 桜', 'ogawa', 'negotiating', 0],
                ['株式会社日々企画', '福田 太郎', 'fukuda', 'lead', 5],
                ['大空物流株式会社', '山口 真理', 'yamaguchi', 'paused', 4],
                ['月見製作所株式会社', '藤田 悠', 'fujita', 'negotiating', 2],
                ['株式会社ナナイロ', '松本 玲子', 'matsumoto', 'active', 2],
                ['山吹不動産株式会社', '池田 健', 'ikeda', 'lead', 5],
                ['株式会社モリタ文具', '柴田 葵', 'shibata', 'active', 3],
                ['合同会社キタカゼ', '遠藤 航', 'endo', 'active', 0],
                ['株式会社こもれび', '前田 美月', 'maeda', 'lead', 2],
            ];

            foreach ($rows as $index => [$company, $name, $alias, $status, $owner]) {
                Customer::firstOrCreate(['email' => $alias.'@example.jp'], [
                    'company' => $company,
                    'name' => $name,
                    'status' => $status,
                    'user_id' => $owners[$owner]->id,
                    'contacted_at' => today()->subDays($index),
                ]);
            }
        });
    }
}
