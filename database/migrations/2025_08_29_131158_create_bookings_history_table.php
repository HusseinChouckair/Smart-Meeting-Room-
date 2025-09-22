use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsHistoryTable extends Migration
{
    public function up()
    {
        Schema::create('bookings_history', function (Blueprint $table) {
            $table->id('BookingID');
            $table->unsignedBigInteger('RoomID');
            $table->unsignedBigInteger('UserID');
            $table->dateTime('StartTime');
            $table->dateTime('EndTime');
            $table->enum('Status', ['Pending', 'Confirmed', 'Cancelled'])->default('Pending');
            $table->timestamps();

            $table->foreign('RoomID')->references('RoomID')->on('rooms')->onDelete('cascade');
            $table->foreign('UserID')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings_history');
    }
}
