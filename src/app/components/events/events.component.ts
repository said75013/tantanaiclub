import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-events',
  imports: [CommonModule],
  templateUrl: './events.component.html',
  styleUrl: './events.component.css'
})
export class EventsComponent {
  events = [
    {
      type: 'Hackathon', typeColor: 'text-orange-400 bg-orange-400/10 border-orange-400/20',
      icon: '⚡',
      title: 'Tan-Tan AI Hackathon 2025',
      date: '15 Juillet 2025',
      time: '09:00 - 20:00',
      location: 'Centre culturel de Tan-Tan',
      desc: '24h pour développer des solutions IA innovantes pour la région du Sahara marocain.',
      spots: 12,
    },
    {
      type: 'Atelier', typeColor: 'text-blue-400 bg-blue-400/10 border-blue-400/20',
      icon: '🧪',
      title: 'Workshop : Deep Learning avec PyTorch',
      date: '22 Juin 2025',
      time: '14:00 - 18:00',
      location: 'En ligne (Zoom)',
      desc: 'Introduction pratique aux réseaux de neurones et à la vision par ordinateur.',
      spots: 5,
    },
    {
      type: 'Webinaire', typeColor: 'text-green-400 bg-green-400/10 border-green-400/20',
      icon: '🎙️',
      title: 'L\'IA au service de l\'agriculture au Maroc',
      date: '28 Juin 2025',
      time: '20:00 - 22:00',
      location: 'En ligne',
      desc: 'Conférence avec des experts en AgriTech sur l\'utilisation de l\'IA pour les agriculteurs marocains.',
      spots: 50,
    },
    {
      type: 'Conférence', typeColor: 'text-purple-400 bg-purple-400/10 border-purple-400/20',
      icon: '🏛️',
      title: 'IA & Culture Amazighe',
      date: '10 Août 2025',
      time: '10:00 - 17:00',
      location: 'Université Ibn Zohr, Agadir',
      desc: 'Comment utiliser l\'IA pour préserver et promouvoir les langues et cultures amazighes.',
      spots: 30,
    },
  ];
}
