import React, { useState, useEffect } from 'react';
import Navbar from '../components/Navbar';
import leadService from '../services/leadService';
import { PieChart, Pie, Cell, ResponsiveContainer, Legend, Tooltip, BarChart, Bar, XAxis, YAxis, CartesianGrid } from 'recharts';
import './Analytics.css';

const Analytics = () => {
  const [analytics, setAnalytics] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchAnalytics();
  }, []);

  const fetchAnalytics = async () => {
    try {
      const data = await leadService.getAnalytics();
      setAnalytics(data.analytics);
    } catch (error) {
      console.error('Error fetching analytics:', error);
    } finally {
      setLoading(false);
    }
  };

  const COLORS = {
    'New': '#3b82f6',
    'Contacted': '#f59e0b',
    'Qualified': '#8b5cf6',
    'Converted': '#10b981',
  };

  const chartData = analytics.map(item => ({
    name: item.status,
    value: parseInt(item.count),
    percentage: parseFloat(item.percentage).toFixed(1),
  }));

  const totalLeads = chartData.reduce((sum, item) => sum + item.value, 0);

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
      <div className="analytics-container">
        <h1>Analytics Dashboard</h1>

        <div className="analytics-summary">
          <div className="summary-card">
            <h3>Total Leads</h3>
            <p className="summary-number">{totalLeads}</p>
          </div>
          {chartData.map((item) => (
            <div key={item.name} className="summary-card" style={{ borderLeft: `4px solid ${COLORS[item.name]}` }}>
              <h3>{item.name}</h3>
              <p className="summary-number">{item.value}</p>
              <p className="summary-percentage">{item.percentage}%</p>
            </div>
          ))}
        </div>

        {totalLeads === 0 ? (
          <div className="empty-state">
            <p>No data available yet. Start adding leads to see analytics!</p>
          </div>
        ) : (
          <div className="charts-grid">
            <div className="chart-card">
              <h2>Lead Distribution (Pie Chart)</h2>
              <ResponsiveContainer width="100%" height={300}>
                <PieChart>
                  <Pie
                    data={chartData}
                    cx="50%"
                    cy="50%"
                    labelLine={false}
                    label={({ name, percentage }) => `${name}: ${percentage}%`}
                    outerRadius={100}
                    fill="#8884d8"
                    dataKey="value"
                  >
                    {chartData.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={COLORS[entry.name]} />
                    ))}
                  </Pie>
                  <Tooltip />
                  <Legend />
                </PieChart>
              </ResponsiveContainer>
            </div>

            <div className="chart-card">
              <h2>Lead Count by Status (Bar Chart)</h2>
              <ResponsiveContainer width="100%" height={300}>
                <BarChart data={chartData}>
                  <CartesianGrid strokeDasharray="3 3" />
                  <XAxis dataKey="name" />
                  <YAxis />
                  <Tooltip />
                  <Bar dataKey="value" fill="#667eea">
                    {chartData.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={COLORS[entry.name]} />
                    ))}
                  </Bar>
                </BarChart>
              </ResponsiveContainer>
            </div>
          </div>
        )}

        <div className="analytics-table">
          <h2>Detailed Breakdown</h2>
          <table>
            <thead>
              <tr>
                <th>Status</th>
                <th>Count</th>
                <th>Percentage</th>
              </tr>
            </thead>
            <tbody>
              {chartData.map((item) => (
                <tr key={item.name}>
                  <td>
                    <span className={`status-badge status-${item.name.toLowerCase()}`}>
                      {item.name}
                    </span>
                  </td>
                  <td>{item.value}</td>
                  <td>{item.percentage}%</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
};

export default Analytics;
