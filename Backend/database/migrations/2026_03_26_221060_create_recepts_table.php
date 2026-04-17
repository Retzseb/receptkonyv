<?php

use App\Models\Recept;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recepts', function (Blueprint $table) {
            $table->id();
            $table->string('nev');
            $table->foreignId('kat_id')->constrained('kategorias')->cascadeOnDelete();
            $table->string('kep_eleresi_ut')->nullable();
            $table->text('leiras');
            $table->date('datum')->default(DB::raw('CURRENT_DATE'));
            $table->timestamps();
        });

        Recept::create([
            'nev' => 'Gulyásleves',
            'kat_id' => 2,
            'kep_eleresi_ut' => 'receptek/klasszikus-gulyasleves.jpg',
            'leiras' => 'A húst mossuk, hártyázzuk, kisebb kockákba vágjuk. A zöldségeket mossuk, pucoljuk. A fokhagymát áttörjük. A hagymát, paprikát és a zellerszárat apró kockába vágjuk, a répákat, zellert, burgonyát kisebb, nagyjából egyforma kockákba vágjuk.',
            'datum' => '2026-03-22'
        ]);
        Recept::create([
            'nev' => 'Répatorta',
            'kat_id' => 3,
            'kep_eleresi_ut' => 'receptek/fekvo-repatorta.jpg',
            'leiras' => 'Készítsük elő a diót és a répát: a diót lepirítjuk, kicsit megtisztítjuk a vékony héjától, majd ledaráljuk, míg a répát kis lyukú reszelőn lereszeljük. Hagyjuk kicsit állni a répát, majd nyomkodjuk ki a levét - de véletlenül se dobjuk ki, ezt fogjuk használni folyadékként.',
            'datum' => '2026-03-22'
        ]);
        Recept::create([
            'nev' => 'Brassói aprópecsenye',
            'kat_id' => 1,
            'kep_eleresi_ut' => 'receptek/brassoi-apropecsenye.jpg',
            'leiras' => 'A húst felkockázzuk, a kétfajta szalonnát szintén.
A szalonnát zsírjára pirítjuk, a pörcöket kivesszük a serpenyőből, és a visszamaradt zsíron nagy lángon kicsit megpirítjuk a húskockákat. Ha már kis színt kaptak, akkor hozzáadjuk a fűszerpaprikát, elkeverjük, majd mehet hozzá a kis kockára vágott paradicsom és felkarikázott paprika.',
            'datum' => '2026-03-22'
        ]);
        Recept::create([
            'nev' => 'Energiabomba saláta',
            'kat_id' => 4,
            'kep_eleresi_ut' => 'receptek/fodroskel-salata.jpg',
            'leiras' => 'A gombákat vizes papírtörlővel megtisztítjuk, félbe, majd vékony szeletekre vágjuk, a petrezselymet is felaprítjuk. A vajat közepes hőmérsékleten egy tapadásmentes serpenyőben felolvasztjuk és beletesszük a felszeletelt gombát. Sózzuk és alaposan borsozzuk, 5-8 perc alatt aranyszínűre sütjük, majd hozzádobjuk a petrezselymet és kiszedjük egy nagyobb tálba. A koktélparadicsomokat félbevágjuk, és a fodros kel vastagabb szárait, a levél ereit letépkedjük. Egy tiszta serpenyőben a magokat szárazon, néhány perc alatt megpirítjuk és szintén félretesszük.',
            'datum' => '2026-03-27'
        ]);
        Recept::create([
            'nev' => 'Párizsi bundás szelet',
            'kat_id' => 1,
            'kep_eleresi_ut' => 'receptek/parizsi-hus.jpg',
            'leiras' => 'A karaj- vagy csirkemell-szeleteket nagyjából 1 cm vékonyra klopfoljuk, sózzuk, borsozzuk, igény szerint megszórhatjuk egy csipet fokhagymaporral. A tojásokat felverjük egy tálban, hozzáadunk 1–2 evőkanál habtejszínt (ettől sűrűbb, de lágy, textruráltabb bundát kap) vagy tejet/vizet, hogy a bunda szép, egyenletes legyen. Ez adja a párizsi jellegzetesen puha, aranyszínű kérgét. A fűszeres hússzeleteket először lisztben forgatjuk meg, majd bőven megmártjuk a tojásban. A tökéletesen vastag bundáért ismételjük meg a forgatást: újra lisztben, majd végül a tojásba mártsuk a hússzeleteket. Nem baj, ha vastagabb réteg marad rajta, ettől lesz igazán nosztalgikus.',
            'datum' => '2026-03-27'
        ]);
        Recept::create([
            'nev' => 'Medvehagyma-krémleves',
            'kat_id' => 2,
            'kep_eleresi_ut' => 'receptek/medve-leves.jpeg',
            'leiras' => 'A medvehagymát felvágjuk, a vöröshagymát felaprítjuk. A krumplit meghámozzuk és felvágjuk. A vajat megolvasztjuk, beletesszük a vöröshagymát, kicsit átkeverjük, majd hozzáadjuk a medvehagymát. 2 perc keverés után mehet hozzá a krumpli. Felöntjük az alaplével, sózzuk, borsozzuk, majd lefedve 20 percig főzzük. Botmixerrel pürésítjük, majd hozzáadjuk a habtejszínt, és elkeverjük.',
            'datum' => '2026-03-27'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recepts');
    }
};
