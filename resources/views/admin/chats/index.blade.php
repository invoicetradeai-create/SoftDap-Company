@extends('layouts.admin')

@section('title', 'All Conversations')
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">


@section('content')
    <div class="conversations-container">
        <div class="header-section">
            <h2 class="page-title">💬 Chat Conversations</h2>
            <div class="header-stats">
                <div class="stat-card">
                    <span class="stat-value">{{ $sessions->total() }}</span>
                    <span class="stat-label">Total Chats</span>
                </div>
                <div class="stat-card accent">
                    <span class="stat-value">{{ $sessions->sum('unread_count') }}</span>
                    <span class="stat-label">Unread</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="conversations-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Contact</th>
                            <th>Messages</th>
                            <th>Status</th>
                            <th>Last Activity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($sessions as $session)
                        <tr class="conversation-row" onclick="window.location='{{ route('admin.chats.show', $session->session_id) }}'">
                            <td data-label="User">
                                <div class="user-info">
                                    <div class="user-avatar">{{ strtoupper(substr($session->user_name ?? 'A', 0, 1)) }}</div>
                                    <div class="user-details">
                                        <strong class="user-name">{{ $session->user_name ?? 'Anonymous' }}</strong>
                                        <small class="user-ip">{{ $session->user_ip }}</small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Contact">
                                <div class="contact-info">
                                    <span class="contact-item">📧 {{ $session->user_email ?? '—' }}</span>
                                    <span class="contact-item">📱 {{ $session->user_phone ?? '—' }}</span>
                                </div>
                            </td>
                            <td data-label="Messages">
                                <span class="message-count">{{ $session->message_count }}</span>
                            </td>
                            <td data-label="Status">
                                @if($session->unread_count > 0)
                                    <span class="badge badge-new">{{ $session->unread_count }} New</span>
                                @else
                                    <span class="badge badge-read">Read</span>
                                @endif
                            </td>
                            <td data-label="Last Activity">
                                <span class="time-ago">{{ \Carbon\Carbon::parse($session->last_message_time)->diffForHumans() }}</span>
                            </td>
                            <td data-label="Actions" onclick="event.stopPropagation()">
                                <div class="action-buttons">
                                    <!-- View -->
                                    <a href="{{ route('admin.chats.show', $session->session_id) }}"
                                       class="action-btn view"
                                       title="View Conversation">
                                        👁
                                    </a>
                                   
                                    <!-- Delete -->
                                    <form action="{{ route('admin.chats.destroy', $session->session_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this conversation?')"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="action-btn delete"
                                                title="Delete Conversation">
                                            🗑
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-message">
                                    <span class="empty-icon">💬</span>
                                    <p>No conversations yet</p>
                                    <small>New chats will appear here</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pagination-wrapper">
            {{ $sessions->links() }}
        </div>
    </div>

    <style>
        .conversations-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            margin: 0;
            font-size: 28px;
            color: #2d465e;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header-stats {
            display: flex;
            gap: 15px;
        }

        .stat-card {
            background: #ffffff;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            min-width: 100px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: #559bcc;
            box-shadow: 0 4px 12px rgba(85, 155, 204, 0.15);
            transform: translateY(-2px);
        }

        .stat-card.accent {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            border: none;
            color: white;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #2d465e;
        }

        .stat-card.accent .stat-value {
            color: white;
        }

        .stat-label {
            font-size: 12px;
            color: #6c757d;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card.accent .stat-label {
            color: rgba(255, 255, 255, 0.9);
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .conversations-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .conversations-table thead {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
        }

        .conversations-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
             background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
        }

        .conversations-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .conversation-row {
            cursor: pointer;
        }

        .conversation-row:hover {
            background-color: #f8f9fa;
            box-shadow: 0 2px 8px rgba(85, 155, 204, 0.1);
        }

        .conversations-table tbody tr:last-child {
            border-bottom: none;
        }

        .conversations-table td {
            padding: 16px;
            color: #495057;
            font-size: 14px;
            vertical-align: middle;
        }

        /* User Info Styling */
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .user-name {
            color: #2d465e;
            font-weight: 600;
            font-size: 15px;
        }

        .user-ip {
            color: #6c757d;
            font-size: 12px;
        }

        /* Contact Info */
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .contact-item {
            font-size: 13px;
            color: #495057;
        }

        /* Message Count */
        .message-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 35px;
            height: 35px;
            background: #f8f9fa;
            border: 2px solid #559bcc;
            border-radius: 8px;
            color: #2d465e;
            font-weight: 700;
            font-size: 14px;
        }

        /* Badges */
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: inline-block;
        }

        .badge-new {
            background: linear-gradient(135deg, #559bcc 0%, #2d465e 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(85, 155, 204, 0.3);
        }

        .badge-read {
            background: #e9ecef;
            color: #6c757d;
        }

        /* Time */
        .time-ago {
            color: #6c757d;
            font-size: 13px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
            border: 2px solid transparent;
            background: #f8f9fa;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .action-btn.view {
            background: linear-gradient(135deg, #559bcc 0%, #2d465e 100%);
            border-color: #559bcc;
        }

        .action-btn.view:hover {
            box-shadow: 0 4px 12px rgba(85, 155, 204, 0.4);
        }

        .action-btn.delete {
            background: #fff;
            border-color: #dc3545;
            color: #dc3545;
        }

        .action-btn.delete:hover {
            background: #dc3545;
            color: white;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        /* Empty State */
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
            opacity: 0.5;
        }

        .empty-message p {
            color: #6c757d;
            font-size: 16px;
            font-weight: 600;
            margin: 0;
        }

        .empty-message small {
            color: #999;
            font-size: 13px;
        }

        /* Pagination */
        .pagination-wrapper {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        /* Mobile Responsive */
        @media screen and (max-width: 768px) {
            .conversations-container {
                padding: 15px;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-title {
                font-size: 22px;
            }

            .header-stats {
                width: 100%;
                justify-content: space-between;
            }

            .stat-card {
                flex: 1;
                min-width: auto;
            }

            .table-responsive {
                overflow-x: visible;
            }

            .conversations-table {
                min-width: 100%;
                border: 0;
            }

            .conversations-table thead {
                 background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
                display: none;
            }

            .conversations-table tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #e9ecef;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            }

            .conversation-row:hover {
                box-shadow: 0 4px 12px rgba(85, 155, 204, 0.15);
            }

            .conversations-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 16px;
                border-bottom: 1px solid #f1f3f5;
                text-align: right;
            }

            .conversations-table td:last-child {
                border-bottom: none;
                justify-content: center;
                padding: 16px;
                background: #f8f9fa;
            }

            .conversations-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #559bcc;
                text-transform: uppercase;
                font-size: 11px;
                letter-spacing: 0.5px;
                flex-shrink: 0;
            }

            .conversations-table td:last-child::before {
                display: none;
            }

            .user-info,
            .contact-info {
                flex-direction: column;
                align-items: flex-end;
                text-align: right;
            }

            .user-avatar {
                order: 2;
            }

            .action-buttons {
                width: 100%;
                justify-content: center;
            }

            .empty-state {
                display: table-cell !important;
                padding: 40px 20px !important;
            }
        }

        /* Tablet */
        @media screen and (min-width: 769px) and (max-width: 1024px) {
            .conversations-table {
                min-width: 800px;
            }

            .conversations-table th,
            .conversations-table td {
                padding: 14px;
                font-size: 13px;
            }
        }

        /* Small Mobile */
        @media screen and (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .stat-card {
                padding: 10px 16px;
            }

            .stat-value {
                font-size: 20px;
            }

            .stat-label {
                font-size: 11px;
            }

            .user-avatar {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .action-btn {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }
        }
    </style>
@endsection