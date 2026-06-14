import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-stats',
  imports: [CommonModule],
  templateUrl: './stats.component.html',
  styleUrl: './stats.component.css'
})
export class StatsComponent {
  stats = [
    { icon: '👨‍💻', value: '150+', label: 'Membres actifs' },
    { icon: '📚', value: '12', label: 'Formations IA' },
    { icon: '🚀', value: '8', label: 'Projets réalisés' },
    { icon: '🏆', value: '3', label: 'Hackathons gagnés' },
  ];
}