@extends('layouts.admin')

@section('title', 'Contact Messages')
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">


@section('content')
    <div class="contact-messages-container">
        <h2 class="page-title">📩 Contact Messages</h2>

        <div class="card">
            <div class="table-responsive">
                <table class="contact-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contacts as $contact)
                        <tr>
                            <td data-label="#">{{ $loop->iteration }}</td>
                            <td data-label="Name"><strong>{{ $contact->name }}</strong></td>
                            <td data-label="Email">{{ $contact->email }}</td>
                            <td data-label="Subject">{{ $contact->subject }}</td>
                            <td data-label="Message">{{ Str::limit($contact->message, 45) }}</td>
                            <td data-label="Date">{{ $contact->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-message">
                                    <span class="empty-icon">📭</span>
                                    <p>No contact messages found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .contact-messages-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-title {
            margin-bottom: 25px;
            font-size: 28px;
            color: #2c3e50;
            font-weight: 600;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .contact-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .contact-table thead {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
        }

        .contact-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
             background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
        }

        .contact-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: background-color 0.2s ease;
        }

        .contact-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .contact-table tbody tr:last-child {
            border-bottom: none;
        }

        .contact-table td {
            padding: 16px;
            color: #495057;
            font-size: 14px;
        }

        .contact-table td strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px !important;
        }

        .empty-message {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .empty-icon {
            font-size: 48px;
        }

        .empty-message p {
            color: #888;
            font-size: 16px;
            margin: 0;
        }

        /* Mobile Responsive Styles */
        @media screen and (max-width: 768px) {
            .contact-messages-container {
                padding: 15px;
            }

            .page-title {
                font-size: 22px;
                margin-bottom: 20px;
            }

            .card {
                border-radius: 8px;
            }

            .table-responsive {
                overflow-x: visible;
            }

            .contact-table {
                min-width: 100%;
                border: 0;
            }

            .contact-table thead {
                 background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
                display: none;
            }

            .contact-table tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #e9ecef;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            }

            .contact-table tbody tr:hover {
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .contact-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 12px 16px;
                border-bottom: 1px solid #f1f3f5;
                text-align: right;
            }

            .contact-table td:last-child {
                border-bottom: none;
            }

            .contact-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #667eea;
                text-transform: uppercase;
                font-size: 12px;
                letter-spacing: 0.5px;
                flex-shrink: 0;
            }

            .contact-table td:first-child {
                background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
                color: white;
                font-weight: bold;
                justify-content: center;
                padding: 12px;
            }

            .contact-table td:first-child::before {
                content: "Message #" attr(data-label);
                color: white;
            }

            .empty-state {
                display: table-cell !important;
                padding: 40px 20px !important;
            }
        }

        /* Tablet Responsive */
        @media screen and (min-width: 769px) and (max-width: 1024px) {
            .contact-messages-container {
                padding: 18px;
            }

            .page-title {
                font-size: 24px;
            }

            .contact-table {
                min-width: 700px;
            }

            .contact-table th,
            .contact-table td {
                padding: 14px;
                font-size: 13px;
            }
        }

        /* Small Mobile */
        @media screen and (max-width: 480px) {
            .contact-messages-container {
                padding: 10px;
            }

            .page-title {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .contact-table td {
                padding: 10px 14px;
                font-size: 13px;
            }

            .contact-table td::before {
                font-size: 11px;
            }

            .empty-icon {
                font-size: 36px;
            }

            .empty-message p {
                font-size: 14px;
            }
        }

        /* Dark Mode Support (Optional) */
        @media (prefers-color-scheme: dark) {
            .contact-messages-container {
                background: #1a1a1a;
            }

            .page-title {
                color: #e9ecef;
            }

            .card {
                background: #2d2d2d;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            }

            .contact-table tbody tr {
                border-bottom-color: #404040;
            }

            .contact-table tbody tr:hover {
                background-color: #383838;
            }

            .contact-table td {
                color: #c9d1d9;
            }

            .contact-table td strong {
                color: #e9ecef;
            }

            @media screen and (max-width: 768px) {
                .contact-table tbody tr {
                    background: #2d2d2d;
                    border-color: #404040;
                }

                .contact-table td {
                    border-bottom-color: #404040;
                }
            }
        }
    </style>
@endsection