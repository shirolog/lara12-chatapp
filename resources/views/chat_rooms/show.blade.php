<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>チャットアプリ-{{ $chatRoom->name }}</title>

    <!-- tailwind css  -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>
    <body class="bg-blue-100">

        <div class="container mx-auto p-2">
            <h1 class="text-xl font-bold text-gray-700">{{ $chatRoom->name }}</h1>
            <div id="messages" class="bg-white h96 overflow-scroll mb-6">
                @if($messages->isNotEmpty())
                    @foreach($messages as $message)
                        <div class="flex  {{ $message->nickname == '自分' ? 'justify-end': 'justify-start' }}">
                            <div class="flex-flex-col">

                                <div class="w-64 bg-gray-200 text-gray-800 mb-2 p-4 rounded-lg sha">
                                    <p class="text-xs text-gray-400 font-semibold">{{ $message->nickname}}</p>
                                    <p>{{ $message->message }}</p>
                                </div>
                                <p>{{ date('Y/m/d H:i', strtotime($message->created_at)) }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <form id="message-form" class="space-y-4">
                @csrf
                <input type="hidden" name="chat_room_id" value="{{ $chatRoom->id }}">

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
                        url: "{{ route('messages.store') }}",
                        method: 'POST',
                        headers:{
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: formData,
                        success:function(response) {
                            if(response.status == 'success'){

                                const position = response.nickname == '自分' ? 'justify-end' : 'justify-start';

                               const tempMessage = $(`
                                    <div class="flex ${position}">
                                        <div class="flex flex-col items-center">

                                            <div class="w-64 bg-blue-500 text-white p-4 mb-2 rounded">
                                                <p class="text-sm font-semibold">${response.nickname}</p>
                                                <p>${response.message}</p>
                                                
                                            </div>
                                                <p>{{ date('Y/m/d H:i', strtotime($message->created_at)) }}</p>
                                        </div>
                                    </div>
                                `);
                                $('#messages').append(tempMessage);
                                form.trigger('reset');

                                // フェードアウトして削除
                                setTimeout(function(){
                                    tempMessage.fadeOut(100, function(){

                                        $(this).remove();

                                        

                                        $('#messages').append(`
                                            <div class="flex ${position}">
                            
                                                <div class="flex flex-col">
                                                    <div class="w-64  bg-gray-200 text-gray-800 mb-2 p-4 rounded-lg">
                                                        <p class="text-xs text-gray-400 font-semibold">${response.nickname}</p>
                                                        <p>${response.message}</p>
                                                    </div>

                                                    <p>{{ date('Y/m/d H:i', strtotime($message->created_at)) }}</p>
                                                </div>

                                            </div>
                                        `);
                                    }); 
                                }, 1000);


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