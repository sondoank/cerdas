import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

window.Pusher = Pusher;
window.Echo = new Echo({
  broadcaster: 'pusher',
  key: '1a263dc627f63a02720a',
  cluster: 'ap1',
  forceTLS: true
});

