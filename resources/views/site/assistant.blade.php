
@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm assistant-card">

                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h4 class="mb-1">TRACKMOVIE AI Assistant</h4>
                        <small class="text-muted">
                            Your personal movie and TV show guide
                        </small>
                    </div>

                    <div class="mt-2 mt-md-0">
                        <button type="button" id="newChatBtn" class="btn btn-sm btn-outline-primary mr-2">
                            <i class="fas fa-plus"></i> New Chat
                        </button>

                        <button type="button" id="clearChatBtn" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash"></i> Clear Chat
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <div id="chatMessages"
                         class="chat-messages p-3 mb-3"
                         style="height: 400px; overflow-y: auto;">

                      <div class="assistant-message mb-3">
                        <div class="d-inline-block rounded p-3">
                            Hi! I'm your TRACKMOVIE assistant.
                            Tell me what kind of movie or TV show you're looking for!
                        </div>
                      </div>

                    </div>

                    <form id="chatForm"
                          data-url="{{ route('assistant.ask') }}">

                        @csrf

                        <div class="input-group">
                            <input
                                type="text"
                                id="message"
                                class="form-control"
                                placeholder="Ask me for a recommendation..."
                                maxlength="1000"
                                autocomplete="off"
                                required
                            >

                            <div class="input-group-append mx-2">
                                <button type="submit" class="btn btn-primary">
                                    Send
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
