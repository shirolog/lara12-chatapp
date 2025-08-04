<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>チャットアプリ-{{ $ChatRoom->name }}</title>

    <!-- tailwind css  -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
    <body class="bg-blue-100">
        <div class="container mx-auto p-2">
            <h1 class="text-xl font-bold text-gray-700">{{ $ChatRoom->name }}</h1>
            <div id="messages" class="bg-white"></div>
            <form id="message-form" class="space-y-4">
                @csrf
                <input type="hidden" name="chat_room_id" value="{{ $ChatRoom->id }}">

                <div>
                    <label for="nickname" class="text-gray-700 ">名前</label>
                    <input type="text" name="nickname" class="bg-white" id="nickname" required maxlength="8" placeholder="yamada">
                </div>

                <div>
                    <label for="message" class="text-gray-700 ">メッセージ</label>
                    <textarea rows="3" name="message" class="bg-white" id="message" required></textarea>
                </div>

                <button type="submit" class="bg-green-500 text-white px-2 rounded">送信</button>
            </form>
        </div>

        
        <!-- jquery cdn -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#message-form').submit(function(e){
                    e.preventDefault();
        
                    const form = $(this);
                    const formData = form.serialize();
        
                    $.ajax({
                        url: '{{ route('messages.store') }}',
                        method: 'POST',
                        headers:{
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: formData,
                        success:function(response) {
                            if(response.status == 'success'){
                                $('#messages').append(`
                                    <div class="p-2 border-b border-gray-200">
                                        <strong>${response.nickname}</strong>: ${response.message}
                                    </div>
                                `);
                                form.trigger('reset');
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;
                                let errorMessages = '';
                                for (let field in errors) {
                                    errorMessages += `${errors[field].join('<br>')}\n`;
                                }
                                alert(errorMessages);
                            } else {
                                alert('サーバーエラーが発生しました。');
                            }
                        }
                    });
                });
            });
        </script>
        

    </body>
</html>