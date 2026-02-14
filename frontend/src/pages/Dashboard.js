import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import Navbar from '../components/Navbar';
import leadService from '../services/leadService';
import { FiUsers, FiPhone, FiCheckCircle, FiDollarSign } from 'react-icons/fi';
import './Dashboard.css';

const Dashboard = () => {
  const [stats, setStats] = useState({
    new: 0,
    contacted: 0,
    qualified: 0,
    converted: 0,
  });
  const [recentLeads, setRecentLeads] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const fetchDashboardData = async () => {
    try {
      const [analyticsRes, leadsRes] = await Promise.all([
        leadService.getAnalytics(),
        leadService.getAllLeads(1, 5),
      ]);

      const statsData = { new: 0, contacted: 0, qualified: 0, converted: 0 };
      analyticsRes.analytics.forEach(item => {
        statsData[item.status.toLowerCase()] = parseInt(item.count);
      });

      setStats(statsData);
      setRecentLeads(leadsRes.leads);
    } catch (error) {
      console.error('Error fetching dashboard data:', error);
    } finally {
      setLoading(false);
    }
  };

  const statCards = [
    { title: 'New Leads', value: stats.new, icon: <FiUsers />, color: '#3b82f6' },
    { title: 'Contacted', value: stats.contacted, icon: <FiPhone />, color: '#f59e0b' },
    { title: 'Qualified', value: stats.qualified, icon: <FiCheckCircle />, color: '#8b5cf6' },
    { title: 'Converted', value: stats.converted, icon: <FiDollarSign />, color: '#10b981' },
  ];

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="loading-container">Loading...</div>
      </>
    );
  }

  return (
    <>
      <Navbar />
      <div className="dashboard-container">
        <div className="dashboard-header">
          <h1>Dashboard</h1>
          <Link to="/leads/new" className="add-lead-btn">+ Add New Lead</Link>
        </div>

        <div className="stats-grid">
          {statCards.map((stat, index) => (
            <div key={index} className="stat-card" style={{ borderLeft: `4px solid ${stat.color}` }}>
              <div className="stat-icon" style={{ color: stat.color }}>
                {stat.icon}
              </div>
              <div className="stat-info">
                <h3>{stat.value}</h3>
                <p>{stat.title}</p>
              </div>
            </div>
          ))}
        </div>

        <div className="recent-leads-section">
          <div className="section-header">
            <h2>Recent Leads</h2>
            <Link to="/leads">View All</Link>
          </div>

          {recentLeads.length === 0 ? (
            <div className="empty-state">
              <p>No leads yet. Start by adding your first lead!</p>
              <Link to="/leads/new" className="add-lead-btn">Add Lead</Link>
            </div>
          ) : (
            <div className="leads-table">
              <table>
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Company</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  {recentLeads.map((lead) => (
                    <tr key={lead.id}>
                      <td>{lead.name}</td>
                      <td>{lead.email}</td>
                      <td>{lead.company || '-'}</td>
                      <td>
                        <span className={`status-badge status-${lead.status.toLowerCase()}`}>
                          {lead.status}
                        </span>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
      </div>
    </>
  );
};

export default Dashboard;
