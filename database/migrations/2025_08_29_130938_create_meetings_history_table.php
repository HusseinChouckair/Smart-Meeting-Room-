use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMeetingsHistoryTable extends Migration
{
    public function up()
    {
        Schema::create('meetings_history', function (Blueprint $table) {
            $table->id('MeetingID');
            $table->string('Title');
            $table->text('Agenda');
            $table->unsignedBigInteger('BookingID');
            $table->timestamps();

            $table->foreign('BookingID')->references('BookingID')->on('bookings_history')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('meetings_history');
    }
}
